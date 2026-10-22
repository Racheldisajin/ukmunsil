<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\UkmDocument;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Display shared documents for the logged-in student's UKM.
     */
    public function index(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader;

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai perwakilan UKM.');
        }

        $documents = $ukm->documents()->with('user')->paginate(15);
        $categories = UkmDocument::CATEGORIES;

        return view('mahasiswa.documents.index', compact('ukm', 'documents', 'categories'));
    }

    /**
     * Store a newly uploaded document by student.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:'.implode(',', array_keys(UkmDocument::CATEGORIES))],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip', 'max:10240'], // 10MB max
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $fileType = $file->getClientOriginalExtension();
        $path = $file->store('ukm_documents/'.$ukm->slug, 'public');

        UkmDocument::create([
            'ukm_id' => $ukm->id,
            'user_id' => $user->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'file_path' => $path,
            'file_name' => $originalName,
            'file_size' => $fileSize,
            'file_type' => $fileType,
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah dan dapat diakses oleh Dosen Pembimbing serta Admin.');
    }

    /**
     * Delete an uploaded document (only if uploaded by this student).
     */
    public function destroy(UkmDocument $document): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($document->user_id !== $user->id) {
            return back()->with('error', 'Anda hanya dapat menghapus dokumen yang Anda unggah sendiri.');
        }

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Download or view document.
     */
    public function download(UkmDocument $document): StreamedResponse
    {
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }
}
