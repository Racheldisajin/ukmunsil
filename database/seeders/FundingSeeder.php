<?php

namespace Database\Seeders;

use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Database\Seeder;

class FundingSeeder extends Seeder
{
    /**
     * Seed sample funding proposals and receipts across UKMs.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $period = Period::where('is_active', true)->first() ?? Period::first();

        if (! $period) {
            return;
        }

        $ukms = Ukm::with(['leader', 'advisor'])->take(8)->get();

        if ($ukms->isEmpty()) {
            return;
        }

        // 1. UKM Basket - Approved by Admin & Partially Verified Receipts
        $ukmBasket = $ukms->firstWhere('slug', 'ukm-basket') ?? $ukms[0];
        $prop1 = FundingProposal::updateOrCreate(
            ['ukm_id' => $ukmBasket->id, 'title' => 'Bantuan Partisipasi Liga Mahasiswa & Kejuaraan Nasional 2026'],
            [
                'user_id' => $ukmBasket->leader_id,
                'period_id' => $period->id,
                'description' => "Pengajuan bantuan dana akomodasi, pendaftaran tim, dan perlengkapan jersey tanding kontingen UKM Basket Universitas Siliwangi pada ajang Liga Mahasiswa (LIMA).\n\nRAB:\n1. Pendaftaran tim: Rp 2.000.000\n2. Transportasi & Konsumsi: Rp 3.500.000\n3. Perlengkapan tanding: Rp 1.500.000",
                'amount_requested' => 7000000,
                'amount_approved' => 6500000,
                'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
                'lecturer_notes' => 'Direkomendasikan untuk disetujui. Tim basket aktif berlatih dan memiliki peluang medali.',
                'admin_notes' => 'Disetujui pencairan sebesar Rp 6.500.000 sesuai pagu anggaran bantuan kejuaraan. Harap segera melampirkan kuitansi LPJ setelah kegiatan.',
                'reviewed_by_lecturer_at' => now()->subDays(12),
                'approved_by_admin_at' => now()->subDays(10),
                'disbursed_at' => now()->subDays(9),
            ]
        );

        // Receipts for UKM Basket
        FundingReceipt::updateOrCreate(
            ['funding_proposal_id' => $prop1->id, 'title' => 'Pembayaran Biaya Pendaftaran Resmi Liga Mahasiswa'],
            [
                'ukm_id' => $ukmBasket->id,
                'user_id' => $ukmBasket->leader_id,
                'amount' => 2000000,
                'receipt_date' => now()->subDays(8),
                'receipt_file' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'status' => FundingReceipt::STATUS_VERIFIED,
                'notes' => 'Kuitansi nomor KW-092/LIMA/2026 berstempel resmi panitia pelaksana.',
                'verification_notes' => 'Kuitansi sah dan telah dicocokkan dengan lembar pendaftaran.',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDays(7),
            ]
        );

        FundingReceipt::updateOrCreate(
            ['funding_proposal_id' => $prop1->id, 'title' => 'Pembelian Jersey Tanding Kontingen Basket'],
            [
                'ukm_id' => $ukmBasket->id,
                'user_id' => $ukmBasket->leader_id,
                'amount' => 1500000,
                'receipt_date' => now()->subDays(5),
                'receipt_file' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'status' => FundingReceipt::STATUS_VERIFIED,
                'notes' => 'Faktur nota toko perlengkapan olahraga Siliwangi Sport.',
                'verification_notes' => 'Nota pembelian sah berstempel toko.',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDays(4),
            ]
        );

        FundingReceipt::updateOrCreate(
            ['funding_proposal_id' => $prop1->id, 'title' => 'Konsumsi & Logistik Atlet Selama Kejuaraan'],
            [
                'ukm_id' => $ukmBasket->id,
                'user_id' => $ukmBasket->leader_id,
                'amount' => 1800000,
                'receipt_date' => now()->subDays(2),
                'receipt_file' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'status' => FundingReceipt::STATUS_PENDING,
                'notes' => 'Nota katering dan konsumsi 12 atlet selama 3 hari tanding.',
            ]
        );

        // 2. UKM Paduan Suara - Menunggu Verifikasi Admin (Disetujui Dosen)
        $ukmChoir = $ukms->firstWhere('slug', 'ukm-paduan-suara') ?? $ukms[1] ?? $ukmBasket;
        FundingProposal::updateOrCreate(
            ['ukm_id' => $ukmChoir->id, 'title' => 'Pengadaan Kostum & Partisipasi Festival Paduan Suara Mahasiswa Jawa Barat'],
            [
                'user_id' => $ukmChoir->leader_id,
                'period_id' => $period->id,
                'description' => "Pengajuan bantuan untuk mendukung keikutsertaan delegasi PSM Unsil pada Festival Paduan Suara tingkat perguruan tinggi se-Jawa Barat di Bandung.\n\nRAB Usulan:\n1. Transportasi bus kampus PP: Rp 3.000.000\n2. Konsumsi tim 30 orang: Rp 3.000.000\n3. Make-up & sewa aksesoris panggung: Rp 2.000.000\nTotal Usulan: Rp 8.000.000",
                'amount_requested' => 8000000,
                'amount_approved' => null,
                'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                'lecturer_notes' => 'Proposal telah ditinjau dan disetujui. Mohon bantuan dana dari biro kemahasiswaan dapat diprioritaskan demi prestasi universitas.',
                'reviewed_by_lecturer_at' => now()->subDays(2),
            ]
        );

        // 3. UKM Robotika / Penalaran - Selesai & LPJ Tuntas 100%
        $ukmTech = $ukms->firstWhere('slug', 'ukm-robotika') ?? $ukms[2] ?? $ukmBasket;
        $prop3 = FundingProposal::updateOrCreate(
            ['ukm_id' => $ukmTech->id, 'title' => 'Pengembangan Prototipe Robot SAR untuk Kontes Robot Indonesia (KRI)'],
            [
                'user_id' => $ukmTech->leader_id,
                'period_id' => $period->id,
                'description' => "Pengadaan komponen mikrokontroler, motor servo, dan sensor ultrasonik untuk perakitan robot divisi SAR nasional.\n\nRAB:\n1. Sensor & aktuator: Rp 3.000.000\n2. Komponen mikrokontroler: Rp 2.000.000",
                'amount_requested' => 5000000,
                'amount_approved' => 5000000,
                'status' => FundingProposal::STATUS_COMPLETED,
                'lecturer_notes' => 'Riset prototipe memenuhi standar divisi KRI Puspresnas.',
                'admin_notes' => 'Disetujui penuh Rp 5.000.000. LPJ telah diaudit dan seluruh kuitansi valid.',
                'reviewed_by_lecturer_at' => now()->subDays(25),
                'approved_by_admin_at' => now()->subDays(22),
                'disbursed_at' => now()->subDays(20),
            ]
        );

        FundingReceipt::updateOrCreate(
            ['funding_proposal_id' => $prop3->id, 'title' => 'Komponen Sensor Lidar & Motor Servo'],
            [
                'ukm_id' => $ukmTech->id,
                'user_id' => $ukmTech->leader_id,
                'amount' => 3000000,
                'receipt_date' => now()->subDays(18),
                'receipt_file' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'status' => FundingReceipt::STATUS_VERIFIED,
                'notes' => 'Nota faktur pajak elektronik PT Elektronika Maju.',
                'verification_notes' => 'Lengkap dengan faktur dan spesifikasi teknis.',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDays(15),
            ]
        );

        FundingReceipt::updateOrCreate(
            ['funding_proposal_id' => $prop3->id, 'title' => 'Board Mikrokontroler & Kabel Konektor'],
            [
                'ukm_id' => $ukmTech->id,
                'user_id' => $ukmTech->leader_id,
                'amount' => 2000000,
                'receipt_date' => now()->subDays(16),
                'receipt_file' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'status' => FundingReceipt::STATUS_VERIFIED,
                'notes' => 'Nota pembelian komponen elektronika.',
                'verification_notes' => 'Kuitansi sah dan terverifikasi.',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDays(15),
            ]
        );

        // 4. UKM Mapala - Perlu Revisi
        $ukmMapala = $ukms->firstWhere('slug', 'ukm-mapala') ?? $ukms[3] ?? $ukmBasket;
        FundingProposal::updateOrCreate(
            ['ukm_id' => $ukmMapala->id, 'title' => 'Ekspedisi Konservasi Alam & Pendataan Flora Fauna Gunung Galunggung'],
            [
                'user_id' => $ukmMapala->leader_id,
                'period_id' => $period->id,
                'description' => 'Kegiatan pendataan keanekaragaman hayati dan penanaman 500 bibit pohon di lereng Gunung Galunggung.',
                'amount_requested' => 4500000,
                'amount_approved' => null,
                'status' => FundingProposal::STATUS_REVISION_REQUIRED,
                'admin_notes' => 'RAB usulan belum melampirkan izin resmi perhutani dan rincian harga bibit per satuan. Silakan revisi proposal.',
                'reviewed_by_lecturer_at' => now()->subDays(5),
            ]
        );
    }
}
