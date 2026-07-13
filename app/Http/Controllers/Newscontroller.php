<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{

    public function index()
    {
        $newsItems = News::orderByDesc('published_at')->get();

        return view('news', compact('newsItems'));
    }

    public function show(News $news)
    {
        $related = News::where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->take(6)
            ->get();

        return view('news-detail', [
            'item'    => $news,
            'related' => $related,
        ]);
    }
}