<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        return view('matakuliah.index', ['items' => Matakuliah::orderBy('kodeMk')->get()]);
    }

    public function create()
    {
        return view('matakuliah.form', ['item' => new Matakuliah]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kodeMk' => 'required|string|size:5|unique:matakuliahs,kodeMk',
            'namaMk' => 'required|string|max:100',
            'sks' => 'required|integer|between:1,6',
        ]);
        Matakuliah::create($data);

        return redirect()->route('matakuliah.index')->with('ok', 'Data ditambahkan.');
    }

    public function edit(Matakuliah $matakuliah)
    {
        return view('matakuliah.form', ['item' => $matakuliah]);
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $matakuliah->update($request->validate([
            'namaMk' => 'required|string|max:100',
            'sks' => 'required|integer|between:1,6',
        ]));

        return redirect()->route('matakuliah.index')->with('ok', 'Data diubah.');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')->with('ok', 'Data dihapus.');
    }
}
