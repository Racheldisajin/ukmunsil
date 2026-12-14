<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LandingSlideController extends Controller
{
    /**
     * Manage customizable landing page slides (e.g. Duta Kampus).
     */
    public function index(): View
    {
        $slides = LandingSlide::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.slides.index', compact('slides'));
    }

    /**
     * Store a new landing page slide.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'badge' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $validated['image_path'] ?? 'images/duta-kampus.png';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('landing_slides', 'public');
        }

        LandingSlide::create([
            'badge' => $validated['badge'] ?? 'SOROTAN KAMPUS',
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'image_path' => $imagePath,
            'cta_label' => $validated['cta_label'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Slide halaman utama berhasil ditambahkan.');
    }

    /**
     * Update an existing landing slide.
     */
    public function update(Request $request, LandingSlide $slide): RedirectResponse
    {
        $validated = $request->validate([
            'badge' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $slide->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath && ! Str::startsWith($imagePath, ['http', 'images/'])) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('landing_slides', 'public');
        } elseif (! empty($validated['image_path'])) {
            $imagePath = $validated['image_path'];
        }

        $slide->update([
            'badge' => $validated['badge'] ?? $slide->badge,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'image_path' => $imagePath,
            'cta_label' => $validated['cta_label'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? $slide->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Slide halaman utama berhasil diperbarui.');
    }

    /**
     * Delete a landing slide.
     */
    public function destroy(LandingSlide $slide): RedirectResponse
    {
        if ($slide->image_path && ! Str::startsWith($slide->image_path, ['http', 'images/'])) {
            Storage::disk('public')->delete($slide->image_path);
        }

        $slide->delete();

        return back()->with('success', 'Slide halaman utama berhasil dihapus.');
    }
}
