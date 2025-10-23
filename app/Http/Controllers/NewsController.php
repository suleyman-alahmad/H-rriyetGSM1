<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('user')->latest()->get();
        return view('news.index', compact('news'));
    }

    public function create()
    {
        $types = News::getTypeOptions();
        return view('news.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,success,danger',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'priority' => 'required|integer|min:1|max:5',
        ]);

        News::create([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'is_active' => $request->boolean('is_active'),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'priority' => $request->priority,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('news.index')
            ->with('success', 'Haber başarıyla oluşturuldu.');
    }

    public function edit(News $news)
    {
        $types = News::getTypeOptions();
        return view('news.edit', compact('news', 'types'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,success,danger',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'priority' => 'required|integer|min:1|max:5',
        ]);

        $news->update([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'is_active' => $request->boolean('is_active'),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'priority' => $request->priority,
        ]);

        return redirect()->route('news.index')
            ->with('success', 'Haber başarıyla güncellendi.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')
            ->with('success', 'Haber başarıyla silindi.');
    }

    public function toggleStatus(News $news)
    {
        $news->update(['is_active' => !$news->is_active]);
        
        $status = $news->is_active ? 'aktif' : 'pasif';
        return redirect()->route('news.index')
            ->with('success', "Haber durumu {$status} olarak güncellendi.");
    }
}