<?php

namespace App\Http\Controllers;

use App\Models\Author;

class AuthorController extends Controller
{
    // Menampilkan daftar semua penulis
    public function index()
    {
        $authors = Author::all();
        return view('Authors.index', compact('authors'));
    }

    // Menampilkan form tambah penulis
    public function create()
    {
        return view('Authors.create');
    }

    // Menyimpan data penulis baru
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:authors'
        ]);

        Author::create($request->all());

        return redirect()->route('authors.index')->with('success', 'Penulis berhasil ditambahkan.');
    }

    // Menampilkan detail penulis
    public function show(Author $author)
    {
        return view('Authors.show', compact('author'));
    }

    // Menampilkan form edit penulis
    public function edit(Author $author)
    {
        return view('Authors.edit', compact('author'));
    }

    // Mengupdate data penulis
    public function update(Request $request, Author $author)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email,' . $author->id
        ]);

        $author->update($request->all());

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    // Menghapus penulis
    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('authors.index')->with('success', 'Penulis berhasil dihapus.');
    }
}
