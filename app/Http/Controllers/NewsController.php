<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of all active news.
     */
    public function index()
    {
        $news = News::where('is_active', true)
            ->orderBy('published_date', 'desc')
            ->paginate(9);

        return view('news.index', compact('news'));
    }

    /**
     * Display the specified news article.
     */
    public function show($slug)
    {
        $article = News::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Get related news (same category or recent)
        $relatedNews = News::where('is_active', true)
            ->where('id', '!=', $article->id)
            ->orderBy('published_date', 'desc')
            ->limit(3)
            ->get();

        return view('news.show', compact('article', 'relatedNews'));
    }
}
