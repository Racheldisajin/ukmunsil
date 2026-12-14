<?php

namespace Tests\Feature;

use App\Models\ActivityPermit;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use App\Services\SikDocxService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class SikDocxExportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private Ukm $ukm;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->period = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Kesenian & Budaya',
            'slug' => 'kesenian-budaya',
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Staf Kemahasiswaan',
            'email' => 'admin.kemahasiswaan@unsil.ac.id',
        ]);

        $this->student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ahmad Mahasiswa',
            'email' => 'ahmad@student.unsil.ac.id',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Taekwondo Siliwangi',
            'slug' => 'ukm-taekwondo-siliwangi',
            'category_id' => $category->id,
            'leader_id' => $this->student->id,
            'is_active' => true,
        ]);
    }

    public function test_api_sik_docx_validation_fails_when_required_fields_missing(): void
    {
        $response = $this->postJson(route('api.sik.docx'), []);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ])
            ->assertJsonValidationErrors([
                'nama_kegiatan',
                'tanggal_mulai',
                'waktu',
                'tempat',
                'no_surat_pemohon',
                'penerima',
            ]);

        $this->assertStringContainsString('Nama kegiatan wajib diisi.', $response->json('errors.nama_kegiatan.0'));
        $this->assertStringContainsString('Tanggal pelaksanaan kegiatan wajib diisi.', $response->json('errors.tanggal_mulai.0'));
        $this->assertStringContainsString('Waktu kegiatan wajib diisi.', $response->json('errors.waktu.0'));
        $this->assertStringContainsString('Tempat pelaksanaan kegiatan wajib diisi.', $response->json('errors.tempat.0'));
        $this->assertStringContainsString('Nomor surat pemohon wajib diisi.', $response->json('errors.no_surat_pemohon.0'));
        $this->assertStringContainsString('Nama atau jabatan penerima surat wajib diisi.', $response->json('errors.penerima.0'));
    }

    public function test_api_sik_docx_generates_and_downloads_valid_docx(): void
    {
        $payload = [
            'nomor_urut' => '0042',
            'tahun' => '2026',
            'tanggal_surat' => '2026-09-20',
            'date_mode' => 'full',
            'lampiran' => '-',
            'perihal' => 'Izin Kegiatan',
            'penerima' => 'Ketua Umum Forum KIP-K',
            'instansi_penerima' => 'di Universitas Siliwangi',
            'no_surat_pemohon' => '019/B/SPM/RK-UNSIL/IX/2026',
            'nama_kegiatan' => 'Sosialisasi dan Aktivasi Layanan BSI',
            'tanggal_mulai' => '2026-09-20',
            'tanggal_selesai' => '2026-09-20',
            'waktu' => '18.00 WIB s.d Selesai',
            'tempat' => 'Zoom Meeting',
            'pendanaan' => 'non_dipa',
            'jabatan_pejabat' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'nama_pejabat' => 'Nurul Hiron',
            'nip_pejabat' => '197508192021211003',
        ];

        $response = $this->post(route('api.sik.docx'), $payload);

        $response->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $response->headers->get('Content-Type')
        );
        $this->assertStringContainsString(
            'Format_SIK_sosialisasi_dan_aktivasi_layanan_bsi_20_September_2026.docx',
            $response->headers->get('Content-Disposition')
        );
    }

    public function test_admin_can_download_docx_for_permit(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Latihan Gabungan Taekwondo',
            'location' => 'Kampus 1 UNSIL',
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-01',
            'start_time' => '08:00',
            'end_time' => '12:00',
            'participant_count' => 50,
            'person_in_charge_name' => 'Ahmad',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_APPROVED,
            'letter_number' => '0099/UN58/KM.01.00/2026',
            'letter_date' => '2026-10-01',
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.permits.letter.docx', $permit->id));

        $response->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $response->headers->get('Content-Type')
        );
    }

    public function test_student_can_download_docx_once_letter_is_sent(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Kejuaraan Wilayah Taekwondo',
            'location' => 'GOR Sukapura',
            'start_date' => '2026-11-15',
            'end_date' => '2026-11-16',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 100,
            'person_in_charge_name' => 'Ahmad',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_APPROVED,
            'letter_number' => '0150/UN58/KM.01.00/2026',
            'letter_date' => '2026-11-10',
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT,
        ]);

        $response = $this->actingAs($this->student)->get(route('mahasiswa.permits.letter.docx', $permit->id));

        $response->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $response->headers->get('Content-Type')
        );
    }

    public function test_admin_can_access_pdf_download_route(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Kejuaraan Wilayah Taekwondo',
            'location' => 'GOR Sukapura',
            'start_date' => '2026-11-15',
            'end_date' => '2026-11-16',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 100,
            'person_in_charge_name' => 'Ahmad',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_APPROVED,
            'letter_number' => '0150/UN58/KM.01.00/2026',
            'letter_date' => '2026-11-10',
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.permits.letter.pdf', $permit->id));

        $response->assertStatus(200)
            ->assertSee('html2pdf.bundle.min.js')
            ->assertSee('downloadPdf()');
    }

    public function test_student_can_access_pdf_download_route_once_letter_is_sent(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Kejuaraan Wilayah Taekwondo',
            'location' => 'GOR Sukapura',
            'start_date' => '2026-11-15',
            'end_date' => '2026-11-16',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 100,
            'person_in_charge_name' => 'Ahmad',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_APPROVED,
            'letter_number' => '0150/UN58/KM.01.00/2026',
            'letter_date' => '2026-11-10',
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT,
        ]);

        $response = $this->actingAs($this->student)->get(route('mahasiswa.permits.letter.pdf', $permit->id));

        $response->assertStatus(200)
            ->assertSee('html2pdf.bundle.min.js')
            ->assertSee('downloadPdf()');
    }

    public function test_student_cannot_access_pdf_download_route_before_letter_is_sent(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Kejuaraan Wilayah Taekwondo',
            'location' => 'GOR Sukapura',
            'start_date' => '2026-11-15',
            'end_date' => '2026-11-16',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 100,
            'person_in_charge_name' => 'Ahmad',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
            'letter_status' => ActivityPermit::LETTER_STATUS_DRAFT,
        ]);

        $response = $this->actingAs($this->student)->get(route('mahasiswa.permits.letter.pdf', $permit->id));

        $response->assertRedirect(route('mahasiswa.permits.show', $permit->id));
    }

    public function test_generated_docx_preserves_kop_footer_and_formatting(): void
    {
        $service = new SikDocxService;
        $outputPath = storage_path('app/templates/test_unit_verification.docx');

        $payload = [
            'nomor_urut' => '0123',
            'tahun' => '2026',
            'tanggal_surat' => '2026-09-20',
            'date_mode' => 'month_year',
            'lampiran' => '-',
            'perihal' => 'Izin Kegiatan',
            'penerima' => 'Ketua Umum Forum KIP-K',
            'instansi_penerima' => 'di Universitas Siliwangi',
            'no_surat_pemohon' => '019/B/SPM/RK-UNSIL/IX/2026',
            'nama_kegiatan' => 'Sosialisasi dan Aktivasi Layanan BSI',
            'tanggal_mulai' => '2026-09-20',
            'tanggal_selesai' => '2026-09-20',
            'waktu' => '18.00 WIB s.d Selesai',
            'tempat' => 'Zoom Meeting',
            'pendanaan' => 'non_dipa',
            'jabatan_pejabat' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'nama_pejabat' => 'Nurul Hiron',
            'nip_pejabat' => '197508192021211003',
        ];

        $generatedPath = $service->generateDocx($payload, $outputPath);

        $this->assertFileExists($generatedPath);

        // Verify ZIP entries: Header, Footer, and Images
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($generatedPath));

        $this->assertNotFalse($zip->locateName('word/header1.xml'), 'Header1 XML must exist in docx');
        $this->assertNotFalse($zip->locateName('word/footer1.xml'), 'Footer1 XML must exist in docx');
        $this->assertNotFalse($zip->locateName('word/media/image1.png'), 'Unsil logo must exist in docx media');
        $this->assertNotFalse($zip->locateName('word/media/image2.jpeg'), 'BLU logo must exist in docx media');

        $headerXml = $zip->getFromName('word/header1.xml');
        $this->assertStringContainsString('Faksimile', $headerXml, 'Header must use Faksimile spelling');
        $this->assertStringContainsString('1080000', $headerXml, 'Header logo must have 3x3 cm extent (1080000 EMU)');
        $this->assertStringContainsString('6120000', $headerXml, 'Divider line must have 17 cm length (6120000 EMU)');
        $this->assertStringContainsString('34925', $headerXml, 'Divider line must be 2.75 pt thickness (34925 EMU)');
        $this->assertStringContainsString('left="992"', $headerXml, 'Kop text must have 1.75 cm left indent (992 twips)');

        $docXml = $zip->getFromName('word/document.xml');
        $this->assertStringContainsString('0123/UN58/KM.01.00/2026', $docXml);
        $this->assertStringContainsString('Sosialisasi dan Aktivasi Layanan BSI', $docXml);
        $this->assertStringContainsString('Nurul Hiron', $docXml);
        $this->assertStringContainsString('197508192021211003', $docXml);
        $this->assertStringContainsString('bottom="1134"', $docXml, 'Document bottom margin must be 2 cm (1134 twips)');
        $this->assertStringContainsString('header="709"', $docXml, 'Header distance must be 1.25 cm (709 twips)');

        // Verify that condition text formatting does not contain bold
        $conditionFormatted = ActivityPermit::formatConditionWithEmphasis('**Berkoordinasi** dengan pihak terkait');
        $this->assertStringNotContainsString('<strong>', $conditionFormatted);
        $this->assertStringNotContainsString('<b>', $conditionFormatted);

        $zip->close();
        @unlink($generatedPath);
    }

    public function test_docx_generation_defaults_to_full_dbm_date_format(): void
    {
        $service = new SikDocxService;
        $outputPath = storage_path('app/templates/test_unit_dmy.docx');

        $payload = [
            'nomor_urut' => '0555',
            'tahun' => '2026',
            'tanggal_surat' => '2026-09-20',
            // date_mode omitted to verify default 'full' (d b m, e.g. 20 September 2026)
            'lampiran' => '-',
            'perihal' => 'Izin Kegiatan',
            'penerima' => 'Ketua Umum UKM',
            'instansi_penerima' => 'di Universitas Siliwangi',
            'no_surat_pemohon' => '001/A/2026',
            'nama_kegiatan' => 'Seminar Mahasiswa',
            'tanggal_mulai' => '2026-09-20',
            'tanggal_selesai' => '2026-09-20',
            'waktu' => '08.00 WIB s.d Selesai',
            'tempat' => 'Aula Rektorat',
            'pendanaan' => 'non_dipa',
            'jabatan_pejabat' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'nama_pejabat' => 'Nurul Hiron',
            'nip_pejabat' => '197508192021211003',
        ];

        $generatedPath = $service->generateDocx($payload, $outputPath);
        $this->assertFileExists($generatedPath);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($generatedPath));
        $docXml = $zip->getFromName('word/document.xml');
        $this->assertStringContainsString('20 September 2026', $docXml);
        $zip->close();
        @unlink($generatedPath);
    }
}
