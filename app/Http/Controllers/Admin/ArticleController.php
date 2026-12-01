<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    // Menampilkan daftar artikel
    public function index()
    {
        $articles = DB::table('education_articles')
            ->orderByDesc('published_at')
            ->get();

        return view('admin.articles.index', compact('articles'));
    }

    // Halaman tambah artikel
    public function create()
    {
        return view('admin.articles.create');
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content' => 'required|string',
        ]);

        DB::table('education_articles')->insert([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'published_at' => now(),
        ]);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan!');
    }

    // Halaman edit artikel
    public function edit($id)
    {
        $article = DB::table('education_articles')
            ->where('article_id', $id)
            ->first();

        if (!$article) {
            return redirect()->route('admin.articles.index')
                ->with('error', 'Artikel tidak ditemukan.');
        }

        return view('admin.articles.edit', compact('article'));
    }

    // Memperbarui artikel
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content' => 'required|string',
        ]);

        $article = DB::table('education_articles')
            ->where('article_id', $id)
            ->first();

        if (!$article) {
            return redirect()->route('admin.articles.index')
                ->with('error', 'Artikel tidak ditemukan.');
        }

        DB::table('education_articles')
            ->where('article_id', $id)
            ->update([
                'title' => $request->title,
                'category' => $request->category,
                'content' => $request->content,
            ]);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    // Menghapus artikel
    public function destroy($id)
    {
        DB::table('education_articles')
            ->where('article_id', $id)
            ->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
}
