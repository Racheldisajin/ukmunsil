<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Ukm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display campus & UKM news management console.
     */
    public function index(): View
    {
        $news = News::with(['ukm', 'author'])->latest('published_at')->latest('id')->paginate(12);
        $ukms = Ukm::orderBy('name')->get(['id', 'name']);

        return view('admin.news.index', compact('news', 'ukms'));
    }

    /**
     * Store a new campus/UKM news article.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'ukm_id' => ['nullable', 'exists:ukms,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news', 'public');
        }

        $isPublished = $request->boolean('is_published', true);

        News::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::random(5),
            'category' => $validated['category'],
            'ukm_id' => $validated['ukm_id'] ?? null,
            'author_id' => Auth::id(),
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'image' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return back()->with('success', 'Berita berhasil diterbitkan.');
    }

    /**
     * Update an existing news article.
     */
    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'ukm_id' => ['nullable', 'exists:ukms,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $news->image;
        if ($request->hasFile('image')) {
            if ($imagePath && ! Str::startsWith($imagePath, ['http', 'images/'])) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('news', 'public');
        }

        $isPublished = $request->boolean('is_published');

        $news->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'ukm_id' => $validated['ukm_id'] ?? null,
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'image' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($news->published_at ?? now()) : null,
        ]);

        return back()->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Delete a news article.
     */
    public function destroy(News $news): RedirectResponse
    {
        if ($news->image && ! Str::startsWith($news->image, ['http', 'images/'])) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
