<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use Illuminate\Http\Request;

class HoodieController extends Controller
{
    public function index()
    {
        $hoodies = Hoodie::latest()->get();
        return view('hoodies.index', compact('hoodies'));
    }

    public function create()
    {
        return view('hoodies.create');
    }

    public function store(Request $request)
    {
        Hoodie::create($this->cek($request));
        return redirect()->route('hoodies.kelola');
    }

    public function edit(Hoodie $hoodie)
    {
        return view('hoodies.edit', compact('hoodie'));
    }

    public function update(Request $request, Hoodie $hoodie)
    {
        $hoodie->update($this->cek($request));
        return redirect()->route('hoodies.kelola');
    }
    public function kelola()
    {
        $hoodies = Hoodie::latest()->get();
        return view('hoodies.kelola', compact('hoodies'));
    }
    public function destroy(Hoodie $hoodie)
    {
        $hoodie->delete();
        return redirect()->route('hoodies.kelola');
    }

    private function cek(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'ukuran' => 'required|in:S,M,L,XL',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hoodies', 'public');
        }

        return $data;
    }
}