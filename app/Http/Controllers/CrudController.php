<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Pola CRUD generik. Setiap modul cukup mendefinisikan model, rute, judul, field, dan kolom tabel.
 * Bentuk field: nama => [label, tipe, aturan-validasi, opsi?]  (tipe: text, textarea, number, date, email,
 * password, url, select, checkbox, file)
 */
abstract class CrudController extends Controller
{
    abstract protected function model(): string;
    abstract protected function route(): string;
    abstract protected function title(): string;
    abstract protected function fields(): array;
    abstract protected function columns(): array; // kunci (boleh relasi: lembaga.nama) => label

    protected function with(): array { return []; }
    protected function scope($q) { return $q; }
    protected function order($q) { return $q->latest('id'); }
    protected function prepare(array $d, $item = null): array { return $d; }
    protected function defaults(): array { return []; }

    private function cfg(): array
    {
        return ['title' => $this->title(), 'route' => $this->route(), 'columns' => $this->columns(), 'fields' => $this->fields()];
    }

    private function find($id)
    {
        $m = $this->model();
        return $this->scope($m::query())->findOrFail($id);
    }

    private function data(Request $r): array
    {
        $d = $r->validate(collect($this->fields())->map(fn ($f) => $f[2])->all(), $this->pesan(), $this->atribut());
        foreach ($this->fields() as $n => $f) {
            if ($f[1] === 'checkbox') {
                $d[$n] = $r->boolean($n);
            } elseif ($f[1] === 'file') {
                unset($d[$n]);
                if ($r->hasFile($n)) {
                    $file = $r->file($n);
                    $d[$n] = 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
                }
            }
        }
        return $d;
    }

    public function index()
    {
        $m = $this->model();
        $items = $this->order($this->scope($m::with($this->with())))->get();
        return view('crud.index', ['c' => $this->cfg(), 'items' => $items]);
    }

    public function create()
    {
        $m = $this->model();
        return view('crud.form', ['c' => $this->cfg(), 'item' => new $m($this->defaults())]);
    }

    public function store(Request $r)
    {
        $m = $this->model();
        $m::create($this->prepare($this->data($r)));
        return redirect()->route($this->route() . '.index')->with('ok', 'Data ditambahkan.');
    }

    public function edit($id)
    {
        return view('crud.form', ['c' => $this->cfg(), 'item' => $this->find($id)]);
    }

    public function update(Request $r, $id)
    {
        $item = $this->find($id);
        $item->update($this->prepare($this->data($r), $item));
        return redirect()->route($this->route() . '.index')->with('ok', 'Data diperbarui.');
    }

    public function destroy($id)
    {
        $this->find($id)->delete();
        return back()->with('ok', 'Data dihapus.');
    }
}
