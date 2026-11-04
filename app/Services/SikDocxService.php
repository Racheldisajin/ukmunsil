<?php

namespace App\Services;

use App\Models\ActivityPermit;
use Exception;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

class SikDocxService
{
    /**
     * Get path to the base Word template.
     */
    public function getBaseTemplatePath(): string
    {
        $storagePath = storage_path('app/templates/Format_Surat_Izin_Kegiatan.docx');
        if (file_exists($storagePath)) {
            return $storagePath;
        }

        $resourcePath = resource_path('templates/Format_Surat_Izin_Kegiatan.docx');
        if (file_exists($resourcePath)) {
            return $resourcePath;
        }

        throw new Exception('File template Format_Surat_Izin_Kegiatan.docx tidak ditemukan di storage/app/templates maupun resources/templates.');
    }

    /**
     * Generate .docx document from raw payload or ActivityPermit.
     *
     * @param  array<string, mixed>  $data
     * @return string Path to generated .docx file
     */
    public function generateDocx(array $data, ?string $customOutputPath = null): string
    {
        $templatePath = $this->getBaseTemplatePath();

        $namaKegiatan = $data['nama_kegiatan'] ?? 'Kegiatan';
        $tanggalSurat = $data['tanggal_surat'] ?? now()->format('Y-m-d');
        $cleanKegiatan = Str::slug($namaKegiatan, '_');
        $cleanTanggal = date('d_F_Y', strtotime($tanggalSurat));

        $fileName = "Format_SIK_{$cleanKegiatan}_{$cleanTanggal}.docx";
        $outputPath = $customOutputPath ?: storage_path("app/public/sik/{$fileName}");

        if (! is_dir(dirname($outputPath))) {
            mkdir(dirname($outputPath), 0755, true);
        }

        $tmpJson = tempnam(sys_get_temp_dir(), 'sik_payload_').'.json';
        file_put_contents($tmpJson, json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        $scriptPath = base_path('app/Services/SikDocxGenerator.py');

        // Execute Python generator
        $cmd = sprintf(
            'python %s --input %s --template %s --output %s',
            escapeshellarg($scriptPath),
            escapeshellarg($tmpJson),
            escapeshellarg($templatePath),
            escapeshellarg($outputPath)
        );

        $result = Process::run($cmd);

        if (file_exists($tmpJson)) {
            @unlink($tmpJson);
        }

        if (! $result->successful() || ! file_exists($outputPath)) {
            // Fallback to node script if python failed
            $nodeScript = base_path('scripts/generate_sik_docx.cjs');
            $nodeCmd = sprintf(
                'node %s --input %s --template %s --output %s',
                escapeshellarg($nodeScript),
                escapeshellarg($tmpJson),
                escapeshellarg($templatePath),
                escapeshellarg($outputPath)
            );
            $nodeResult = Process::run($nodeCmd);

            if (! file_exists($outputPath)) {
                throw new Exception('Gagal membuat file .docx SIK: '.($result->errorOutput() ?: $result->output() ?: $nodeResult->errorOutput()));
            }
        }

        return $outputPath;
    }

    /**
     * Prepare standardized payload from ActivityPermit model.
     *
     * @return array<string, mixed>
     */
    public function buildPayloadFromPermit(ActivityPermit $permit, array $overrides = []): array
    {
        $startDate = $permit->start_date ? $permit->start_date->format('Y-m-d') : now()->format('Y-m-d');
        $endDate = $permit->end_date ? $permit->end_date->format('Y-m-d') : $startDate;

        $rawRecipient = $permit->letter_recipient ?: $permit->getDefaultRecipient();
        $penerimaClean = trim(preg_replace('/\s*di Universitas Siliwangi\s*$/i', '', $rawRecipient));

        $payload = [
            'nomor_urut' => $permit->letter_number ? preg_replace('/\/.*$/', '', $permit->letter_number) : '',
            'tahun' => $permit->letter_date ? $permit->letter_date->format('Y') : date('Y'),
            'tanggal_surat' => $permit->letter_date ? $permit->letter_date->format('Y-m-d') : now()->format('Y-m-d'),
            'date_mode' => 'month_year',
            'lampiran' => $permit->letter_attachment ?: '-',
            'perihal' => $permit->letter_subject ?: 'Izin Kegiatan',
            'penerima' => $penerimaClean,
            'instansi_penerima' => 'di Universitas Siliwangi',
            'no_surat_pemohon' => $permit->reference_letter_number ?: ('019/B/SPM/RK-UNSIL/IX/'.date('Y')),
            'nama_kegiatan' => $permit->title,
            'tanggal_mulai' => $startDate,
            'tanggal_selesai' => $endDate,
            'hari_tanggal' => $permit->letter_schedule_day_date ?: $permit->getDefaultScheduleDayDate(),
            'waktu' => $permit->letter_schedule_time ?: $permit->getDefaultScheduleTime(),
            'tempat' => $permit->letter_schedule_place ?: $permit->location,
            'pendanaan' => 'non_dipa',
            'ketentuan' => $permit->getConditionsArray(),
            'jabatan_pejabat' => $permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'nama_pejabat' => $permit->signatory_name ?: 'Nurul Hiron',
            'nip_pejabat' => $permit->signatory_nip ?: '197508192021211003',
        ];

        return array_merge($payload, $overrides);
    }
}
