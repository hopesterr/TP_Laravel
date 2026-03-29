<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['user', 'tags', 'comments'])->get();
        return view('articles.index', compact('articles'));
    }

    public function show($id)
    {
        $article = Article::with(['user', 'tags', 'comments.user'])->findOrFail($id);
        return view('articles.show', compact('article'));
    }
}