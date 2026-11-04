<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SikDocxService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SikApiController extends Controller
{
    public function __construct(
        protected SikDocxService $docxService
    ) {}

    /**
     * Endpoint POST /api/sik/docx
     * Menerima JSON isian, mengisi template, lalu mengembalikan file Format_SIK_[nama-kegiatan]_[tanggal].docx.
     */
    public function generateDocx(Request $request): BinaryFileResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'waktu' => 'required|string|max:255',
            'tempat' => 'required|string',
            'no_surat_pemohon' => 'required|string|max:255',
            'penerima' => 'required|string|max:255',
            'instansi_penerima' => 'nullable|string|max:255',
            'nomor_urut' => 'nullable|string|max:50',
            'tahun' => 'nullable|string|max:10',
            'tanggal_surat' => 'nullable|date',
            'date_mode' => 'nullable|in:full,month_year',
            'lampiran' => 'nullable|string|max:100',
            'perihal' => 'nullable|string|max:255',
            'pendanaan' => 'nullable|in:non_dipa,dipa',
            'ketentuan' => 'nullable|array',
            'ketentuan.*' => 'string',
            'jabatan_pejabat' => 'nullable|string|max:255',
            'nama_pejabat' => 'nullable|string|max:255',
            'nip_pejabat' => 'nullable|string|max:50',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'waktu.required' => 'Waktu kegiatan wajib diisi.',
            'tempat.required' => 'Tempat pelaksanaan kegiatan wajib diisi.',
            'no_surat_pemohon.required' => 'Nomor surat pemohon wajib diisi.',
            'penerima.required' => 'Nama atau jabatan penerima surat wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_surat.date' => 'Format tanggal surat tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi formulir SIK gagal. Silakan periksa kembali data isian.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $filePath = $this->docxService->generateDocx($validated);

            $namaKegiatan = Str::slug($validated['nama_kegiatan'], '_');
            $tanggalSurat = ! empty($validated['tanggal_surat'])
                ? date('d_F_Y', strtotime($validated['tanggal_surat']))
                : date('d_F_Y');
            $downloadFileName = "Format_SIK_{$namaKegiatan}_{$tanggalSurat}.docx";

            return response()->download($filePath, $downloadFileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghasilkan dokumen Word (.docx): '.$e->getMessage(),
            ], 500);
        }
    }
}
