<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class GenreController extends Controller
{
    // Menampilkan daftar genre
    public function index()
    {
        $genres = Genre::all();
        return view('genres.index', compact('genres'));
    }

    // Form tambah genre
    public function create()
    {
        return view('genres.create');
    }

    // Simpan data genre
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Genre::create($request->all());

        return redirect()->route('genres.index')->with('success', 'Genre berhasil ditambahkan.');
    }

    // Tampilkan detail genre
    public function show(Genre $genre)
    {
        return view('genres.show', compact('genre'));
    }

    // Form edit genre
    public function edit(Genre $genre)
    {
        return view('genres.edit', compact('genre'));
    }

    // Update data genre
    public function update(Request $request, Genre $genre)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $genre->update($request->all());

        return redirect()->route('genres.index')->with('success', 'Genre berhasil diperbarui.');
    }

    // Hapus genre
    public function destroy(Genre $genre)
    {
        $genre->delete();
        return redirect()->route('genres.index')->with('success', 'Genre berhasil dihapus.');
    }
}
