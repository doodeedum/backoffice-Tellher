<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleApiController extends Controller
{
    // Menampilkan semua artikel edukasi
    public function index()
    {
        $articles = Article::orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $articles
        ]);
    }
}