<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Ukm;
use App\Models\UkmDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentManagementController extends Controller
{
    /**
     * Display centralized archive of all official UKM documents.
     * Accessible by both Super Admin and Operator Kemahasiswaan.
     */
    public function index(Request $request): View
    {
        $query = UkmDocument::with(['ukm.category', 'user'])
            ->latest();

        if ($request->filled('ukm_id')) {
            $query->where('ukm_id', $request->integer('ukm_id'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('q')) {
            $search = trim($request->query('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('ukm', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $documents = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => UkmDocument::count(),
            'sk' => UkmDocument::where('category', UkmDocument::CATEGORY_SK_KEPENGURUSAN)->count(),
            'ad_art' => UkmDocument::where('category', UkmDocument::CATEGORY_AD_ART)->count(),
            'proposal' => UkmDocument::where('category', UkmDocument::CATEGORY_PROPOSAL)->count(),
            'lpj' => UkmDocument::where('category', UkmDocument::CATEGORY_LAPORAN_KEGIATAN)->count(),
            'ukm_with_docs' => UkmDocument::distinct('ukm_id')->count('ukm_id'),
        ];

        $ukms = Ukm::orderBy('name')->get(['id', 'name', 'slug']);
        $categories = UkmDocument::CATEGORIES;

        return view('admin.documents.index', compact('documents', 'stats', 'ukms', 'categories'));
    }

    /**
     * Store and archive an official document for any UKM (Admin & Operator).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ukm_id' => ['required', 'exists:ukms,id'],
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:'.implode(',', array_keys(UkmDocument::CATEGORIES))],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip', 'max:10240'], // 10MB
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $ukm = Ukm::findOrFail($validated['ukm_id']);
        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $fileType = $file->getClientOriginalExtension();
        $path = $file->store('ukm_documents/'.$ukm->slug, 'public');

        $document = UkmDocument::create([
            'ukm_id' => $ukm->id,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'file_path' => $path,
            'file_name' => $originalName,
            'file_size' => $fileSize,
            'file_type' => $fileType,
            'description' => $validated['description'] ?? null,
        ]);

        // Send notification to UKM Leader
        if ($ukm->leader_id) {
            AppNotification::send(
                $ukm->leader_id,
                'Arsip Dokumen Resmi Baru Ditambahkan',
                "Biro Kemahasiswaan telah menambahkan berkas arsip resmi '{$document->title}' ke repositori UKM Anda.",
                'document',
                route('mahasiswa.documents.index')
            );
        }

        return back()->with('success', "Dokumen resmi '{$document->title}' berhasil diarsipkan untuk ormawa {$ukm->name}.");
    }

    /**
     * Delete an archived document (Admin & Operator).
     */
    public function destroy(UkmDocument $document): RedirectResponse
    {
        $title = $document->title;
        $ukmName = $document->ukm ? $document->ukm->name : 'UKM';

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', "Berkas arsip '{$title}' dari {$ukmName} berhasil dihapus.");
    }

    /**
     * Download or view document directly from admin archive.
     */
    public function download(UkmDocument $document): StreamedResponse|RedirectResponse
    {
        if (! Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Berkas fisik "'.$document->file_name.'" tidak ditemukan di server penyimpanan.');
        }

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }
}
