<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use App\Models\UkmDocument;
use App\Models\UkmFinancialTransaction;
use App\Models\UkmMemberDue;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with roles, categories, periods,
     * and the complete 33 UKMs of Universitas Siliwangi.
     */
    public function run(): void
    {
        // 1. Create Core Users with Full Institutional Hierarchy
        $admin = User::create([
            'name' => 'Administrator Kemahasiswaan',
            'email' => 'admin@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'nip_nim' => '198501012010121001',
            'phone' => '081234567890',
            'department' => 'Biro Kemahasiswaan & Alumni Universitas Siliwangi',
            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80',
        ]);

        $operator = User::create([
            'name' => 'Operator Kemahasiswaan',
            'email' => 'operator@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
            'nip_nim' => '198705122012041003',
            'phone' => '081223344556',
            'department' => 'Staf Pelayanan Biro Kemahasiswaan & Ormawa',
            'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
        ]);

        $bendahara = User::create([
            'name' => 'Hj. Endah Sulistiyowati, S.E., M.M.',
            'email' => 'bendahara@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_BENDAHARA,
            'nip_nim' => '197508202001122001',
            'phone' => '081399887766',
            'department' => 'Biro Keuangan & Akuntansi Universitas Siliwangi',
            'avatar' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=200&q=80',
        ]);

        $katim = User::create([
            'name' => 'Drs. H. Maman Suherman, M.Pd.',
            'email' => 'katim@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_KATIM,
            'nip_nim' => '196904101994031002',
            'phone' => '081122334455',
            'department' => 'Ketua Tim Pembinaan Minat, Bakat & Ormawa',
            'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80',
        ]);

        $wr3 = User::create([
            'name' => 'Prof. Dr. Ir. H. Asep Hidayat, M.Si.',
            'email' => 'wr3@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_WR3,
            'nip_nim' => '196502181990021001',
            'phone' => '081233445566',
            'department' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80',
        ]);

        $dosen1 = User::create([
            'name' => 'Dr. Ir. Budi Santoso, M.Kom.',
            'email' => 'dosen@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_DOSEN,
            'nip_nim' => '197903152005011002',
            'phone' => '081298765432',
            'department' => 'Fakultas Teknik - Teknik Informatika',
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
        ]);

        $dosen2 = User::create([
            'name' => 'Dr. Ratna Dewi, M.Sn.',
            'email' => 'dosen2@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_DOSEN,
            'nip_nim' => '198207222008122003',
            'phone' => '081387654321',
            'department' => 'Fakultas Keguruan dan Ilmu Pendidikan',
            'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&q=80',
        ]);

        $mhs1 = User::create([
            'name' => 'Ahmad Farhan',
            'email' => 'mahasiswa@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102001',
            'phone' => '085712345678',
            'department' => 'Pendidikan Jasmani (Semester 6)',
            'avatar' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=200&q=80',
        ]);

        $mhs2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'mahasiswa2@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102045',
            'phone' => '085798765432',
            'department' => 'Pendidikan Bahasa & Sastra (Semester 6)',
            'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80',
        ]);

        $mhs3 = User::create([
            'name' => 'Rian Pratama',
            'email' => 'mahasiswa3@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '230103012',
            'phone' => '085811223344',
            'department' => 'Manajemen Bisnis (Semester 4)',
            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
        ]);

        $mhs4 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'mahasiswa4@ukm.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '230104088',
            'phone' => '085855667788',
            'department' => 'Ilmu Ekonomi (Semester 4)',
            'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200&q=80',
        ]);

        // 2. Create Categories harmonized with UNSIL & Green/Gold Palette
        $catOlahraga = Category::create([
            'name' => 'Olahraga & Bela Diri',
            'slug' => 'olahraga-dan-bela-diri',
            'description' => 'Meningkatkan sportivitas, kebugaran fisik, kekompakan, dan prestasi atletik kampus Universitas Siliwangi.',
            'icon' => 'trophy',
            'color_theme' => 'emerald',
        ]);

        $catSeni = Category::create([
            'name' => 'Seni & Kebudayaan',
            'slug' => 'seni-dan-kebudayaan',
            'description' => 'Mengembangkan talenta musikalitas, teater, karawitan Sunda, dan seni pertunjukan kontemporer.',
            'icon' => 'palette',
            'color_theme' => 'amber',
        ]);

        $catRiset = Category::create([
            'name' => 'Penalaran & Riset Sains',
            'slug' => 'penalaran-dan-riset-sains',
            'description' => 'Wadah pengembangan kreativitas intelektual, riset ilmiah, astronomi, dan inovasi teknologi mahasiswa.',
            'icon' => 'cpu',
            'color_theme' => 'teal',
        ]);

        $catMedia = Category::create([
            'name' => 'Media, Pers & Fotografi',
            'slug' => 'media-pers-dan-fotografi',
            'description' => 'Eksplorasi jurnalistik kritis, karya sinematografi, fotografi seni, dan publikasi multimedia kampus.',
            'icon' => 'camera',
            'color_theme' => 'emerald',
        ]);

        $catAlam = Category::create([
            'name' => 'Kepanduan, Bela Negara & Alam',
            'slug' => 'kepanduan-bela-negara-dan-alam',
            'description' => 'Pendidikan kepemimpinan alam terbuka, kepanduan pramuka, disiplin resimen, dan konservasi lingkungan hidup.',
            'icon' => 'compass',
            'color_theme' => 'green',
        ]);

        $catSosial = Category::create([
            'name' => 'Kemanusiaan & Kerohanian',
            'slug' => 'kemanusiaan-dan-kerohanian',
            'description' => 'Bakti kemanusiaan Palang Merah, pertolongan pertama, pembinaan karakter moral, dan kegiatan kerohanian.',
            'icon' => 'heart-handshake',
            'color_theme' => 'amber',
        ]);

        $catKepemimpinan = Category::create([
            'name' => 'Kewirausahaan & Lembaga Mahasiswa',
            'slug' => 'kewirausahaan-dan-lembaga-mahasiswa',
            'description' => 'Ekonomi koperasi mandiri, keprotokolan kampus, dan lembaga perwakilan aspirasi mahasiswa.',
            'icon' => 'briefcase',
            'color_theme' => 'emerald',
        ]);

        // 3. Create Periods
        $periodPast = Period::create([
            'name' => '2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        $periodCurrent = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        // 4. Complete List of 33 UKMs from Universitas Siliwangi
        $ukmList = [
            [
                'name' => 'UKM Taekwondo Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Ketangguhan Fisik, Kedisiplinan Mental, dan Sportivitas Sejati',
                'short_description' => 'Pembinaan atlet beladiri Taekwondo berprestasi nasional dari tingkat Kyorugi tarung hingga Poomsae jurus.',
                'description' => 'UKM Taekwondo Siliwangi membina para atlet mahasiswa dalam seni beladiri asal Korea dengan fokus pada kedisiplinan diri, ketangkasan fisik, dan prestasi kejuaraan mahasiswa nasional (POMNAS dan Kejurprov).',
                'vision' => 'Menjadi UKM beladiri unggulan di Jawa Barat yang mencetak atlet berprestasi dan berkarakter kesatria.',
                'mission' => "1. Menyelenggarakan latihan terprogram teknik Kyorugi dan Poomsae.\n2. Mengikuti kejuaraan taekwondo antar perguruan tinggi.\n3. Menanamkan nilai sportivitas dan integritas tinggi.",
                'room_location' => 'Gedung PKM Lt. 1, Hall Beladiri',
                'email' => 'taekwondo@unsil.ac.id',
                'instagram' => '@taekwondo_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Bulutangkis (Badminton Club)',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Smash Your Limits, Fly to the Victory',
                'short_description' => 'Wadah atlet bulutangkis mahasiswa dalam membina teknik, strategi pertandingan, dan prestasi turnamen kampus.',
                'description' => 'UKM Bulutangkis Universitas Siliwangi mewadahi mahasiswa pecinta bulutangkis baik jenjang prestasi kompetisi maupun rekreasi sehat, didukung lapangan indoor berstandar PBSI.',
                'vision' => 'Mencetak atlet bulutangkis bermental juara yang menjunjung sportivitas dan membawa nama harum almamater.',
                'mission' => "1. Latihan intensif 3 kali seminggu bersama pelatih profesional.\n2. Menggelar Kejuaraan Siliwangi Badminton Open tahunan.\n3. Mengirimkan delegasi ke ajang POMDA dan POMNAS.",
                'room_location' => 'GOR Bulutangkis Indoor Kampus 1',
                'email' => 'badminton@unsil.ac.id',
                'instagram' => '@badminton_unsil',
                'status' => Ukm::STATUS_APPROVED_BY_LECTURER, // Siap divalidasi Admin!
                'cover_image' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=300&q=80',
                'submission_notes' => 'Pengajuan struktur pengurus periode 2025/2026 dan kalender turnamen tahunan.',
                'lecturer_notes' => 'Jadwal latihan dan susunan kepengurusan lengkap dan sangat baik. Disetujui untuk validasi dan penerbitan admin.',
                'submitted_at' => now()->subDays(3),
                'reviewed_by_lecturer_at' => now()->subHours(6),
            ],
            [
                'name' => 'UKM Karawitan & Seni Sunda',
                'category_id' => $catSeni->id,
                'leader_id' => $mhs4->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Ngamumule Budaya Sunda, Nanjungkeun Seni Karawitan Tatar Siliwangi',
                'short_description' => 'Pelestarian seni musik gamelan Sunda salendro pelog, tembang cianjuran, dan kreasi musik etnis Nusantara.',
                'description' => 'UKM Karawitan Universitas Siliwangi merupakan wadah dedikasi mahasiswa dalam merawat identitas luhur kebudayaan Sunda melalui alunan gamelan, degung, kacapi suling, dan tembang tradisi.',
                'vision' => 'Menjadi episentrum pelestarian dan revitalisasi seni karawitan Sunda di kalangan generasi muda akademisi.',
                'mission' => "1. Melatih kemahiran menabuh instrumen gamelan Sunda secara teratur.\n2. Mengiringi prosesi wisuda dan upacara resmi universitas.\n3. Mengadakan festival karawitan antar-pelajar dan mahasiswa.",
                'room_location' => 'Sanggar Seni Budaya PKM Lt. 2',
                'email' => 'karawitan@unsil.ac.id',
                'instagram' => '@karawitan_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Bola Basket Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'One Team, One Dream, Play with Passion and Honor',
                'short_description' => 'Komunitas basket kampus yang aktif dalam pembinaan fundamental, defense agresif, dan kompetisi liga mahasiswa.',
                'description' => 'UKM Bola Basket Siliwangi aktif melatih tim putra dan putri dalam strategi taktikal modern, ketahanan fisik, serta berkompetisi di kejuaraan mahasiswa regional LIMA Basketball.',
                'vision' => 'Menjadi tim basket mahasiswa papan atas di Jawa Barat dengan mental juara dan kekeluargaan erat.',
                'mission' => "1. Latihan intensif fundamental dribbling, shooting, and tactical defense.\n2. Mengikuti kompetisi liga mahasiswa nasional.\n3. Membangun solidaritas antar-atlet.",
                'room_location' => 'Lapangan Basket Outdoor & Indoor GOR Siliwangi',
                'email' => 'basketball@unsil.ac.id',
                'instagram' => '@basketball_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Karate-Do Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Pribadi Tangguh Berkarakter Bushido dan Menjunjung Kejujuran',
                'short_description' => 'Perguruan karate mahasiswa yang mengajarkan teknik Kata indah, Kumite taktis, dan falsafah hidup luhur.',
                'description' => 'Mewadahi mahasiswa dalam beladiri karate di bawah naungan FORKI. Membina mental tahan banting, sportivitas, serta kesiapan tanding pada ajang kejuaraan daerah dan nasional.',
                'vision' => 'Mencetak karateka berprestasi tinggi yang berakhlak mulia dan tangguh menghadapi tantangan.',
                'mission' => "1. Memperkuat teknik Kata dan Kumite secara konsisten.\n2. Menjalin persaudaraan antar dojo universitas se-Indonesia.",
                'room_location' => 'Dojo Karate PKM Lantai 1',
                'email' => 'karate@unsil.ac.id',
                'instagram' => '@karate_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Softball & Baseball',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Strike Fast, Run Hard, Win as One',
                'short_description' => 'Klub olahraga softball kampus dengan fokus pada batting presisi, pitching akurat, dan strategi fielding.',
                'description' => 'UKM Softball mengasah keterampilan pitching, catching, dan home run batting dalam atmosfer tim yang sangat suportif dan berdaya saing di turnamen antar-kampus.',
                'vision' => 'Mengembangkan olahraga softball di lingkungan kampus dan meraih podium di turnamen nasional.',
                'mission' => "1. Latihan rutin batting cage dan fielding strategi.\n2. Menumbuhkan chemistry dan kekompakan tim.",
                'room_location' => 'Lapangan Olahraga Kampus 2',
                'email' => 'softball@unsil.ac.id',
                'instagram' => '@softball_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1508344928928-7165b67de128?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1508344928928-7165b67de128?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM SPOT (Seni Fotografi & Multimedia)',
                'category_id' => $catMedia->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Menangkap Makna di Balik Setiap Lensa dan Cerita Visual',
                'short_description' => 'Komunitas fotografi seni, street photo, human interest, videografi dokumenter, dan pameran visual karya.',
                'description' => 'UKM SPOT merupakan wadah bagi para pegiat lensa kamera, lighting artist, dan videografer muda kampus untuk mengasah kepekaan komposisi visual serta menggelar pameran foto tahunan.',
                'vision' => 'Menjadi wadah eksplorasi visual terdepan yang menghasilkan karya fotografi humanis dan bernilai estetika tinggi.',
                'mission' => "1. Mengadakan hunting foto tematik dan workshop kurasi visual.\n2. Menggelar pameran fotografi tahunan Siliwangi Photo Expo.",
                'room_location' => 'Gedung PKM Lt. 2, Studio Gelap & Multimedia',
                'email' => 'spot@unsil.ac.id',
                'instagram' => '@spot_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Tarung Derajat (Satlat UNSIL)',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Aku Ramah Bukan Berarti Takut, Aku Tunduk Bukan Berarti Takluk',
                'short_description' => 'Seni beladiri asli Indonesia (Boxer) pembentuk keberanian, ketangguhan fisik, dan pengendalian diri sejati.',
                'description' => 'Kawah candradimuka petarung Tarung Derajat Satuan Latihan Universitas Siliwangi membina mahasiswa dalam teknik pukulan, tendangan, bantingan, kuncian, dan seni gerak berprestasi.',
                'vision' => 'Mencetak atlet Tarung Derajat tangguh berjiwa ksatria yang menghormati sesama dan berprestasi nasional.',
                'mission' => "1. Menyelenggarakan latihan fisik dan teknik beladiri Boxer terarah.\n2. Mengirimkan atlet terbaik ke ajang kejuaraan daerah dan nasional.",
                'room_location' => 'Plaza PKM & Lapangan Beladiri Satlat',
                'email' => 'tarungderajat@unsil.ac.id',
                'instagram' => '@tarungderajat_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Tenis Meja Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Kecepatan, Refleks, dan Ketepatan Pukulan Berprestasi',
                'short_description' => 'Klub tenis meja kampus pembina teknik spin, smash cepat, footwork lincah, dan turnamen berkala.',
                'description' => 'UKM Tenis Meja melatih kecepatan respon mata-tangan, variasi spin servis, dan ketahanan mental bermain di bawah tekanan turnamen beregu maupun tunggal.',
                'vision' => 'Menjadi pusat pembinaan atlet tenis meja mahasiswa yang kompetitif dan berprestasi di tingkat LLDIKTI.',
                'mission' => "1. Latihan intensif variasi putaran bola topspin dan backspin.\n2. Mengadakan turnamen rektor cup tenis meja.",
                'room_location' => 'Hall Tenis Meja Gedung Olahraga Kampus',
                'email' => 'tenismeja@unsil.ac.id',
                'instagram' => '@tenismeja_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1609710228159-0fa9bd7c0827?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1609710228159-0fa9bd7c0827?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Mahasiswa Pecinta Alam (KANIWATA)',
                'category_id' => $catAlam->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Lestari Alamku, Tabah Jiwaku, Menjelajah Nusantara dengan Rasa Hormat',
                'short_description' => 'Organisasi pecinta alam legendaris UNSIL yang bergerak di bidang mountaineering, caving, rafting, dan konservasi alam.',
                'description' => 'Kaniwata mendidik mental pantang menyerah, survival rimba gunung, navigasi darat, susur gua (speleologi), arung jeram, serta advokasi pelestarian lingkungan hidup dan tanggap bencana.',
                'vision' => 'Mewujudkan rimbawan mahasiswa yang tangguh, berbudi luhur, dan aktif menjaga kelestarian alam nusantara.',
                'mission' => "1. Pendidikan dasar navigasi darat, survival, dan rock climbing.\n2. Aksi konservasi penanaman pohon dan susur sungai.\n3. Tim relawan tanggap darurat bencana alam.",
                'room_location' => 'Gedung PKM Sayap Barat, Basecamp KANIWATA',
                'email' => 'kaniwata@unsil.ac.id',
                'instagram' => '@kaniwata_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Persekutuan Mahasiswa Kristen (PMK)',
                'category_id' => $catSosial->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Kasih yang Mempersatukan, Melayani dengan Ketulusan Hati',
                'short_description' => 'Wadah persekutuan rohani, pembinaan karakter moral, ibadah bersama, dan aksi sosial kepedulian sesama.',
                'description' => 'UKM PMK membina persekutuan iman Kristen yang hangat, memperkuat integritas moral akademisi, serta aktif dalam kegiatan donor darah dan bakti kasih panti asuhan.',
                'vision' => 'Menjadi garam dan terang di tengah kehidupan kampus dengan karakter yang mencerminkan kasih Kristus.',
                'mission' => "1. Menyelenggarakan ibadah rutin dan pendalaman iman.\n2. Melaksanakan bakti sosial kemanusiaan lintas komunitas.",
                'room_location' => 'Gedung PKM Lt. 2, Ruang Pembinaan Rohani',
                'email' => 'pmk@unsil.ac.id',
                'instagram' => '@pmk_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Seni Musik Siliwangi',
                'category_id' => $catSeni->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Harmoni Nada, Jiwa Kreatif, dan Melodi Generasi Berbakat',
                'short_description' => 'Wadah ekspresi musisi kampus dari format akustik, band rock/jazz, hingga produksi aransemen lagu original.',
                'description' => 'UKM Seni Musik memfasilitasi studio latihan rekaman, pelatihan teknik instrumen (gitar, drum, bass, keyboard, vocal), dan penyelenggaraan parade konser musik tahunan Siliwangi Music Fest.',
                'vision' => 'Menjadi wadah musisi mahasiswa yang produktif melahirkan karya orisinal dan berdaya saing industri musik.',
                'mission' => "1. Workshop aransemen musik dan rekaman audio digital.\n2. Mengadakan parade musik tahunan dan acoustic night.",
                'room_location' => 'Gedung PKM Lt. 2, Studio Musik Kedap Suara',
                'email' => 'senimusik@unsil.ac.id',
                'instagram' => '@senimusik_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Futsal Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Skill, Stamina, Solidaritas, dan Kemenangan Tim',
                'short_description' => 'Komunitas futsal kampus pencetak atlet taktis, passing cepat, dan juara turnamen futsal mahasiswa regional.',
                'description' => 'UKM Futsal memiliki tim putra dan putri dengan program latihan formasi taktis 3-1, 2-2, dan 4-0 modern, rutin menjuarai turnamen futsal antarmahasiswa se-Priangan Timur dan Jawa Barat.',
                'vision' => 'Menjadi kekuatan futsal mahasiswa nomor satu di Jawa Barat dengan kedisiplinan dan teknik unggul.',
                'mission' => "1. Latihan fisik dan simulasi pertandingan taktis 2 kali seminggu.\n2. Menyelenggarakan Siliwangi Futsal Championship tahunan.",
                'room_location' => 'Lapangan Futsal Siliwangi Sport Center',
                'email' => 'futsal@unsil.ac.id',
                'instagram' => '@futsal_unsil',
                'status' => Ukm::STATUS_DRAFT, // Siap diajukan Mahasiswa!
                'cover_image' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Pencak Silat Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs4->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Melestarikan Warisan Leluhur, Membela Kebenaran dan Kehormatan Bangsa',
                'short_description' => 'Seni beladiri warisan budaya bangsa yang mengedepankan jurus jurus tradisi, tanding silat, dan seni tunggal/ganda.',
                'description' => 'Pencak Silat Siliwangi menghimpun berbagai perguruan silat dalam naungan IPSI untuk bersama-sama melestarikan seni pusaka Nusantara serta menorehkan medali emas pada Kejuaraan Silat Antarbangsa.',
                'vision' => 'Melestarikan keluhuran seni beladiri pencak silat dan melahirkan pesilat berprestasi dunia.',
                'mission' => "1. Latihan jurus tanding, seni tunggal, ganda, dan regu.\n2. Ikut serta dalam Kejuaraan Nasional Pencak Silat.",
                'room_location' => 'Padepokan Beladiri Silat PKM Lt. 1',
                'email' => 'pencaksilat@unsil.ac.id',
                'instagram' => '@pencaksilat_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Korps Protokol Mahasiswa (KPM)',
                'category_id' => $catKepemimpinan->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Etika, Dedikasi, dan Citra Positif Perhelatan Resmi Kampus',
                'short_description' => 'Duta keprotokolan resmi universitas yang bertugas dalam tata upacara, master of ceremony (MC), dan liaison officer (LO).',
                'description' => 'Korps Protokol Mahasiswa melatih public speaking, etika pergaulan internasional (table manner), tata tempat, tata upacara wisuda, dan penyambutan pejabat kenegaraan di lingkungan universitas.',
                'vision' => 'Menjadi korps protokol mahasiswa terbaik yang profesional, beretika tinggi, dan merepresentasikan martabat universitas.',
                'mission' => "1. Pembinaan intensif public speaking, MC formal, dan keprotokolan negara.\n2. Mengawal seremonial resmi universitas dengan standar protokoler tinggi.",
                'room_location' => 'Gedung Rektorat Lt. 1, Sekretariat KPM',
                'email' => 'protokol@unsil.ac.id',
                'instagram' => '@protokol_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Teater & Sastra Panggung 28',
                'category_id' => $catSeni->id,
                'leader_id' => $mhs4->id,
                'advisor_id' => $dosen1->id, // Dosen Dr. Budi Santoso
                'slogan' => 'Cermin Kehidupan, Suara Jiwa, dan Ekspresi Rasa di Atas Papan Panggung',
                'short_description' => 'Laboratorium seni peran, penulisan naskah drama kritis, dramaturgi, tata artistik, dan pementasan semesteran.',
                'description' => 'Teater 28 Siliwangi merupakan ruang perlawanan estetis mahasiswa untuk mengkritisi realitas sosial lewat pementasan lakon teater realis, monolog, sastra panggung, dan pantomim bermutu tinggi.',
                'vision' => 'Menjadi komunitas teater mahasiswa yang berani bersuara kritis, humanis, dan estetis melalui karya seni panggung.',
                'mission' => "1. Pelatihan olah tubuh, olah vokal, dan olah rasa keaktoran.\n2. Memproduksi pementasan teater besar tahunan.",
                'room_location' => 'Gedung PKM Lt. 1, Ruang Teater Eksperimental',
                'email' => 'teater@unsil.ac.id',
                'instagram' => '@teater28_unsil',
                'status' => Ukm::STATUS_APPROVED_BY_LECTURER, // Siap divalidasi Admin Kemahasiswaan!
                'cover_image' => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=300&q=80',
                'submission_notes' => 'Halo Bapak Dr. Budi Santoso, mohon izin meninjau rancangan naskah lakon tahunan dan proposal kepengurusan periode 2025/2026.',
                'lecturer_notes' => 'Pengajuan telah diperiksa dan disetujui oleh Dosen Pembimbing. Berkas AD/ART dan SK pengurus lengkap. Diteruskan ke Admin Kemahasiswaan.',
                'submitted_at' => now()->subDays(2),
                'reviewed_by_lecturer_at' => now()->subDay(),
            ],
            [
                'name' => 'UKM Tinju (Boxing Club Siliwangi)',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Fokus, Kekuatan Pukulan, dan Daya Tahan Petarung Sejati',
                'short_description' => 'Klub tinju amatir kampus yang mengasah pukulan jab-cross, hook, uppercut, serta stamina fisik atlet ring.',
                'description' => 'UKM Tinju membina atlet tinju mahasiswa di bawah aturan tinju amatir PERTINA, memadukan latihan cardio berkekuatan tinggi, sparring taktis aman, dan teknik bertahan yang tangguh.',
                'vision' => 'Melahirkan petinju mahasiswa berprestasi yang berdisiplin baja dan pantang menyerah.',
                'mission' => "1. Latihan kekuatan pukulan, skipping, pad work, dan footwork intensif.\n2. Mengikuti seleksi kejuaraan tinju amatir daerah.",
                'room_location' => 'Ring Tinju GOR Siliwangi',
                'email' => 'tinju@unsil.ac.id',
                'instagram' => '@boxing_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Gerakan Pramuka Racana Siliwangi',
                'category_id' => $catAlam->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Ikhlas Bakti Bina Bangsa Berbudi Bawa Laksana',
                'short_description' => 'Pramuka Pandega perguruan tinggi pembina kemandirian, kepemimpinan pramuka, pengembaraan, dan bakti karya masyarakat.',
                'description' => 'Racana Siliwangi mendidik calon pemimpin bangsa berjiwa Tri Satya dan Dasa Darma melalui kegiatan kepramukaan perguruan tinggi, perkemahan wirakarya, dan kursus mahir dasar (KMD).',
                'vision' => 'Menjadi wadah kepanduan perguruan tinggi yang unggul, berkarakter mulia, dan siap memajukan nusa bangsa.',
                'mission' => "1. Pembinaan kepemimpinan anggota racana pandega.\n2. Melaksanakan pengabdian masyarakat di desa binaan.",
                'room_location' => 'Sanggar Pramuka Racana Siliwangi Gd. PKM',
                'email' => 'pramuka@unsil.ac.id',
                'instagram' => '@pramuka_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Kajian Ilmiah Studi Islam (KISI)',
                'category_id' => $catSosial->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Cendekia Muslim Berintegritas, Menebar Kebaikan Berbasis Ilmu',
                'short_description' => 'Lembaga dakwah kampus pembina keislaman moderat, kajian fikih kontemporer, tahsin Al-Quran, dan sosial kemanusiaan.',
                'description' => 'UKM KISI menjadi sarana pembinaan spiritual mahasiswa muslim, penyelenggara kajian ilmiah bertaraf nasional, pembinaan tahfiz Al-Quran, serta aksi kepedulian sosial yatim piatu.',
                'vision' => 'Mewujudkan generasi akademisi muslim yang berilmu amaliah, beramal ilmiah, dan berakhlakul karimah.',
                'mission' => "1. Menggelar seminar dan kajian keislaman tematik secara rutin.\n2. Mengadakan kelas tahsin dan tahfiz Al-Quran bagi sivitas.",
                'room_location' => 'Masjid Kampus Al-Muhajirin / Gd. PKM Lt. 2',
                'email' => 'kisi@unsil.ac.id',
                'instagram' => '@kisi_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Tenis Lapangan Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Akurasi Servis, Kekuatan Pukulan, dan Semangat Kompetisi Fair Play',
                'short_description' => 'Klub olahraga tenis lapangan kampus dengan fasilitas lapangan hard-court dan program latihan terarah.',
                'description' => 'UKM Tenis Lapangan melatih teknik pukulan forehand, backhand slice, volleys di depan net, serta stamina tanding atlet mahasiswa di kejuaraan tenis tingkat nasional.',
                'vision' => 'Mencetak atlet tenis lapangan berprestasi yang mampu bersaing di kancah mahasiswa nasional.',
                'mission' => "1. Latihan teknik pukulan dan rally konsisten di lapangan tenis kampus.\n2. Berkompetisi di kejuaraan tenis mahasiswa se-Indonesia.",
                'room_location' => 'Lapangan Tenis Outdoor Kampus 1',
                'email' => 'tenislapangan@unsil.ac.id',
                'instagram' => '@tenislapangan_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Kelompok Ilmiah Mahasiswa (KIM)',
                'category_id' => $catRiset->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Riset Berdampak, Inovasi Aplikatif, dan Prestasi Ilmiah Nasional',
                'short_description' => 'Pusat inkubasi Program Kreativitas Mahasiswa (PKM), penulisan karya tulis ilmiah (KTI), dan lomba esai nasional.',
                'description' => 'UKM KIM mendampingi mahasiswa dari berbagai fakultas menyusun proposal riset berkualitas, inovasi terapan, penulisan artikel ilmiah jurnal, hingga menembus PIMNAS (Pekan Ilmiah Mahasiswa Nasional).',
                'vision' => 'Menjadikan Universitas Siliwangi sebagai lumbung prestasi riset dan inovasi sains mahasiswa tingkat nasional.',
                'mission' => "1. Pelatihan intensif metodologi riset dan penulisan PKM 8 bidang.\n2. Mentoring proposal menuju PIMNAS dan kompetisi esai internasional.",
                'room_location' => 'Gedung Perpustakaan Pusat Lt. 3, Innovation Lab',
                'email' => 'kim@unsil.ac.id',
                'instagram' => '@kim_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Sepak Bola Siliwangi (Football Club)',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Semangat Lapangan Hijau Menggapai Kejayaan Kampus',
                'short_description' => 'Tim sepak bola kebanggaan almamater yang berlaga di kompetisi Liga Mahasiswa dan kejuaraan sepak bola daerah.',
                'description' => 'UKM Sepak Bola membina fisik prima, visi bermain luas, passing akurat, dan kekompakan tim dalam formasi 4-3-3 di bawah bimbingan pelatih berlisensi PSSI.',
                'vision' => 'Membentuk skuad sepak bola mahasiswa yang solid, berdisiplin tinggi, dan menjuarai turnamen universitas.',
                'mission' => "1. Latihan fisik dan taktik rutin di Stadion Siliwangi.\n2. Mengikuti kompetisi resmi Liga Mahasiswa sepak bola.",
                'room_location' => 'Stadion Sepak Bola Utama Kampus',
                'email' => 'football@unsil.ac.id',
                'instagram' => '@football_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Kelompok Astronomi & Sains (KAN)',
                'category_id' => $catRiset->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Menyingkap Rahasia Kosmos Melalui Lensa Sains dan Observasi Langit',
                'short_description' => 'Komunitas pengamat benda langit, astrofotografi, astronomi optik, dan edukasi sains keplanetan.',
                'description' => 'UKM KAN mengkaji ilmu astronomi, mengoperasikan teleskop optik untuk observasi kawah bulan, gerhana, planet, galaksi, serta mengadakan malam pengamatan langit bagi masyarakat umum.',
                'vision' => 'Membumikan sains astronomi di kalangan mahasiswa dan mencintai kebesaran alam semesta.',
                'mission' => "1. Observasi rutin benda langit menggunakan teleskop bermotor.\n2. Workshop astrofotografi dan seminar fenomena alam semesta.",
                'room_location' => 'Observatorium Mini Rooftop Gedung Lab Terpadu',
                'email' => 'kan@unsil.ac.id',
                'instagram' => '@kan_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Korps Sukarela PMI (KSR PMI Unit UNSIL)',
                'category_id' => $catSosial->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Setetes Darah Sejuta Harapan, Cepat Tanggap Kemanusiaan',
                'short_description' => 'Relawan kemanusiaan terdepan dalam pertolongan pertama (first aid), donor darah rutin, dan tanggap darurat bencana.',
                'description' => 'KSR PMI Unit UNSIL membina mahasiswa tangguh dalam teknik penyelamatan korban gawat darurat, evakuasi medis, manajemen posko bencana, serta rutin menyumbang ratusan kantong darah setiap semester.',
                'vision' => 'Menjadi unit relawan PMI yang terdepan dalam aksi kemanusiaan dan pelayanan kesehatan darurat.',
                'mission' => "1. Pelatihan pertolongan pertama bersertifikasi PMI.\n2. Menggelar donor darah massal kampus secara berkala.\n3. Terjun langsung ke lokasi bencana alam.",
                'room_location' => 'Gedung PKM Lt. 1, Posko Medis KSR PMI',
                'email' => 'ksrpmi@unsil.ac.id',
                'instagram' => '@ksrpmi_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Lembaga Pers Mahasiswa (LPM Siliwangi)',
                'category_id' => $catMedia->id,
                'leader_id' => $mhs4->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Faktual, Independen, Kritis, dan Menyuarakan Aspirasi Sivitas',
                'short_description' => 'Jurnalisme kampus independen yang memproduksi majalah cetak, liputan investigatif, opini, dan portal berita kampus.',
                'description' => 'Lembaga Pers Mahasiswa mengasah kemampuan reportase lapangan, kode etik jurnalistik, penulisan feature mendalam, layout majalah, dan pengelolaan portal berita kampus terpercaya.',
                'vision' => 'Mewujudkan pers mahasiswa yang independen, kritis, berimbang, dan mencerdaskan kehidupan kampus.',
                'mission' => "1. Menerbitkan buletin dan majalah kampus berkala.\n2. Mengadakan Pelatihan Jurnalistik Tingkat Dasar (PJTD).",
                'room_location' => 'Gedung PKM Lt. 2, Redaksi LPM Siliwangi',
                'email' => 'pers@unsil.ac.id',
                'instagram' => '@pers_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Panahan (Archery Club Siliwangi)',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Satu Sasaran, Konsentrasi Penuh, Ketepatan Bidikan Maksimal',
                'short_description' => 'Pembinaan atlet panahan divisi Recurve, Compound, dan Standar Bow berakurasi tinggi.',
                'description' => 'UKM Panahan melatih ketenangan batin, kekuatan tarikan busur, fokus mental pelepasan anak panah pada sasaran target jarak 30m, 50m, hingga 70m.',
                'vision' => 'Menjadi pusat pembinaan panahan berprestasi yang melahirkan atlet bermental juara dunia.',
                'mission' => "1. Latihan teknik tarikan dan stabilitas rilis rutin.\n2. Mengikuti sirkuit kejuaraan panahan daerah dan nasional.",
                'room_location' => 'Lapangan Panahan Kampus 2 Siliwangi',
                'email' => 'panahan@unsil.ac.id',
                'instagram' => '@archery_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1511295742362-92c96b124e52?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1511295742362-92c96b124e52?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Bola Voli Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Spike Keras, Pertahanan Kuat, Kebersamaan Tanpa Henti',
                'short_description' => 'Tim voli putra dan putri kampus yang aktif dalam latihan spike keras, blok kokoh, dan turnamen antarkampus.',
                'description' => 'UKM Bola Voli melatih ketahanan fisik lompatan vertikal, variasi umpan tosser cerdas, dan formasi pertahanan libero tangguh dalam menghadapi turnamen POMNAS.',
                'vision' => 'Membangun tim bola voli mahasiswa yang kompak, berprestasi, dan disegani di tingkat Jawa Barat.',
                'mission' => "1. Latihan intensif jumping, spike, and digging.\n2. Menyelenggarakan kejuaraan terbuka Siliwangi Volleyball Cup.",
                'room_location' => 'Lapangan Voli Outdoor & GOR Siliwangi',
                'email' => 'voli@unsil.ac.id',
                'instagram' => '@voli_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Women (Pemberdayaan & Seni Kreatif)',
                'category_id' => $catSeni->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Pemberdayaan Perempuan, Seni Tari Ekspresif, dan Keberanian Berkarya',
                'short_description' => 'Komunitas pemberdayaan mahasiswi, edukasi kepemimpinan wanita, seni tari kontemporer, dan karya kreatif.',
                'description' => 'UKM Women membina mahasiswi mandiri melalui workshop kepemimpinan perempuan, seni koreografi tari modern kreasi, kajian gender positif, dan advokasi ruang aman kampus.',
                'vision' => 'Mewujudkan mahasiswi yang berdaya, percaya diri, berkarya aktif, dan memiliki integritas kepemimpinan.',
                'mission' => "1. Pelatihan public speaking, self defense mahasiswi, dan seni tari kreasi.\n2. Seminar edukasi kesetaraan dan pencegahan kekerasan.",
                'room_location' => 'Gedung PKM Lt. 2, Ruang Kreatif Mahasiswi',
                'email' => 'women@unsil.ac.id',
                'instagram' => '@women_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Resimen Mahasiswa (MENWA Mahawarman Yon IX)',
                'category_id' => $catAlam->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Widya Castrena Dharma Siddha - Penyempurnaan Pengabdian dengan Ilmu & Olah Keprajuritan',
                'short_description' => 'Satuan bela negara mahasiswa berdisiplin militer, pembinaan fisik tangguh, kepemimpinan, dan protokoler.',
                'description' => 'Menwa Mahawarman Batalyon IX Universitas Siliwangi mendidik kesadaran bela negara, baris-berbaris (PBB), kepemimpinan lapangan, dan kedisiplinan tinggi untuk menjaga keutuhan NKRI.',
                'vision' => 'Membentuk kader intelektual muda yang memiliki disiplin militer tangguh dan jiwa patriotisme tinggi.',
                'mission' => "1. Pendidikan dasar militer dan kepemimpinan lapangan terarah.\n2. Pengamanan dan pengawalan seremonial akbar universitas.",
                'room_location' => 'Markas Komando Yon IX MENWA Gd. PKM',
                'email' => 'menwa@unsil.ac.id',
                'instagram' => '@menwa_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Paduan Suara Mahasiswa (PSM Gita Suara)',
                'category_id' => $catSeni->id,
                'leader_id' => $mhs2->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Harmoni Vokal Megah yang Mengharumkan Almamater',
                'short_description' => 'Paduan suara konser mahasiswa dengan repertoar klasik, lagu daerah Nusantara, hingga paduan suara internasional.',
                'description' => 'PSM Gita Suara Siliwangi membina vokal soprano, alto, tenor, dan bass dengan standar paduan suara konser bertaraf dunia, rutin mengisi upacara wisuda dan memenangkan kejuaraan paduan suara internasional.',
                'vision' => 'Menjadi paduan suara mahasiswa terkemuka yang unggul dalam musikalitas dan keindahan harmoni suara.',
                'mission' => "1. Latihan olah vokal dan solfeggio intensif setiap pekan.\n2. Menggelar Konser Tahunan Megah di gedung pertunjukan.",
                'room_location' => 'Gedung PKM Lt. 2, Studio Akustik Vokal',
                'email' => 'psm@unsil.ac.id',
                'instagram' => '@psm_gitasuara_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Petanque Siliwangi',
                'category_id' => $catOlahraga->id,
                'leader_id' => $mhs3->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Konsentrasi Presisi, Strategi Lemparan, dan Prestasi Emas',
                'short_description' => 'Olahraga ketangkasan bola besi asal Prancis yang melatih akurasi pointing dan power shooting berprestasi.',
                'description' => 'UKM Petanque Universitas Siliwangi merupakan salah satu lumbung medali atlet kampus di kejuaraan daerah dan POMNAS melalui teknik lemparan bosi pointing mendekati boka dan shooting akurat.',
                'vision' => 'Menjadi barometer olahraga petanque mahasiswa nasional yang melahirkan atlet kontingen Indonesia.',
                'mission' => "1. Latihan intensif ketepatan pointing dan shooting di lapangan gravel.\n2. Mengikuti kejuaraan nasional petanque antar perguruan tinggi.",
                'room_location' => 'Lapangan Petanque Gravel Sport Center',
                'email' => 'petanque@unsil.ac.id',
                'instagram' => '@petanque_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'name' => 'UKM Koperasi Mahasiswa (KOPMA Siliwangi)',
                'category_id' => $catKepemimpinan->id,
                'leader_id' => $mhs4->id,
                'advisor_id' => $dosen2->id,
                'slogan' => 'Mandiri Berwirausaha, Sejahtera Bersama, Jiwa Entrepreneur Muda',
                'short_description' => 'Koperasi mahasiswa pengelola unit usaha ritel kantin, merchandise almamater, dan laboratorium bisnis.',
                'description' => 'KOPMA Siliwangi membina mahasiswa dalam manajemen keuangan koperasi, permodalan usaha rintisan, ritel modern, dan literasi ekonomi kreatif berlandaskan asas kekeluargaan.',
                'vision' => 'Menjadi koperasi mahasiswa mandiri, berdaya saing tinggi, dan pencetak wirausahawan muda sukses.',
                'mission' => "1. Mengelola unit usaha ritel dan merchandise resmi kampus.\n2. Mengadakan Diklat Koperasi dan mentoring bisnis pemula.",
                'room_location' => 'Gedung PKM Lt. 1, Gerai KOPMA Mart',
                'email' => 'kopma@unsil.ac.id',
                'instagram' => '@kopma_unsil',
                'status' => Ukm::STATUS_REVISION_REQUIRED, // Butuh revisi untuk pengujian!
                'cover_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=300&q=80',
                'submission_notes' => 'Pengajuan profil dan rancangan pembukaan gerai baru.',
                'lecturer_notes' => 'Rancangan pembukuan keuangan koperasi dan foto formal struktur divisi mohon diperbaiki dan dilengkapi sebelum diajukan kembali.',
                'submitted_at' => now()->subDays(4),
                'reviewed_by_lecturer_at' => now()->subDays(1),
            ],
            [
                'name' => 'Badan Legislatif Mahasiswa (BLM Universitas)',
                'category_id' => $catKepemimpinan->id,
                'leader_id' => $mhs1->id,
                'advisor_id' => $dosen1->id,
                'slogan' => 'Parlemen Kampus Aspiratif, Pengawasan Berkeadilan, dan Suara Mahasiswa',
                'short_description' => 'Lembaga perwakilan tinggi mahasiswa yang menjalankan fungsi legislasi aturan kampus, pengawasan, dan penganggaran.',
                'description' => 'BLM Universitas Siliwangi merupakan parlemen mahasiswa yang menyerap dan memperjuangkan aspirasi seluruh mahasiswa, mengesahkan undang-undang organisasi kemahasiswaan, serta mengawasi kinerja eksekutif mahasiswa.',
                'vision' => 'Mewujudkan parlemen mahasiswa yang independen, berintegritas, aspiratif, dan mengawal kemajuan demokrasi kampus.',
                'mission' => "1. Menyelenggarakan sidang pleno legislasi kemahasiswaan berkala.\n2. Membuka kanal penyerapan aspirasi mahasiswa secara transparan.",
                'room_location' => 'Gedung PKM Lt. 2, Ruang Sidang Parlemen BLM',
                'email' => 'blm@unsil.ac.id',
                'instagram' => '@blm_unsil',
                'status' => Ukm::STATUS_PUBLISHED,
                'cover_image' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=300&q=80',
            ],
        ];

        // Seed each UKM, with hierarchical structure and activities
        foreach ($ukmList as $idx => $ukmData) {
            $ukmData['slug'] = Str::slug($ukmData['name']);
            $ukmData['history'] = 'Didirikan oleh sekelompok mahasiswa Universitas Siliwangi yang berdedikasi tinggi, UKM ini telah bertumbuh pesat dan konsisten menorehkan prestasi membanggakan bagi almamater di tingkat wilayah, nasional, hingga internasional.';

            if ($ukmData['status'] === Ukm::STATUS_PUBLISHED) {
                $ukmData['submitted_at'] = now()->subDays(15);
                $ukmData['reviewed_by_lecturer_at'] = now()->subDays(10);
                $ukmData['published_at'] = now()->subDays(5);
                $ukmData['submission_notes'] = 'Pengajuan kelengkapan profil dan struktur organisasi periode kepengurusan 2025/2026.';
                $ukmData['lecturer_notes'] = 'Dokumen dan susunan kepengurusan lengkap serta selaras dengan tridharma. Disetujui.';
                $ukmData['admin_notes'] = 'Profil telah divalidasi administratif secara lengkap dan resmi diterbitkan.';
            }

            $createdUkm = Ukm::create($ukmData);

            // Create Organization Structure (Ketua, Wakil, Sekretaris, Bendahara, Kadiv)
            $leaders = [
                ['name' => 'Ahmad Farhan', 'nim' => '220102001', 'position' => 'Ketua Umum', 'department_division' => 'BPH (Badan Pengurus Harian)', 'level' => 1, 'order' => 1, 'photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=200&q=80'],
                ['name' => 'Muhammad Rizky', 'nim' => '220102015', 'position' => 'Wakil Ketua Umum', 'department_division' => 'BPH (Badan Pengurus Harian)', 'level' => 1, 'order' => 2, 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80'],
                ['name' => 'Annisa Rahmawati', 'nim' => '230102088', 'position' => 'Sekretaris Umum', 'department_division' => 'BPH (Badan Pengurus Harian)', 'level' => 2, 'order' => 3, 'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80'],
                ['name' => 'Fadhil Kurniawan', 'nim' => '220102033', 'position' => 'Bendahara Umum', 'department_division' => 'BPH (Badan Pengurus Harian)', 'level' => 2, 'order' => 4, 'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80'],
                ['name' => 'Bagas Wicaksono', 'nim' => '220102077', 'position' => 'Kepala Divisi Teknis & Latihan', 'department_division' => 'Divisi Teknis & Keilmuan', 'level' => 3, 'order' => 5, 'photo' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=200&q=80'],
                ['name' => 'Zahra Amelia', 'nim' => '230102099', 'position' => 'Kepala Divisi Humas & Media', 'department_division' => 'Divisi Humas & Kemitraan', 'level' => 3, 'order' => 6, 'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80'],
            ];

            foreach ($leaders as $m) {
                OrganizationMember::create(array_merge($m, [
                    'ukm_id' => $createdUkm->id,
                    'period_id' => $periodCurrent->id,
                    'phone' => '0812'.rand(10000000, 99999999),
                    'email' => strtolower(str_replace(' ', '.', $m['name'])).'@student.unsil.ac.id',
                    'instagram' => '@'.strtolower(str_replace(' ', '_', $m['name'])),
                ]));
            }

            // Create activities for published and pending UKMs with the requested categories: lomba, pelatihan, pelaksanaan_lomba
            $isPaidEvent = ($idx % 2 === 1);
            $ticketPrice = $isPaidEvent ? (25000 + (($idx % 4) * 15000)) : 0;

            $actPelatihan = Activity::create([
                'ukm_id' => $createdUkm->id,
                'period_id' => $periodCurrent->id,
                'title' => 'Pelatihan & Pembekalan Keterampilan '.$createdUkm->name.' 2025',
                'category' => Activity::CATEGORY_PELATIHAN,
                'slug' => Str::slug('pelatihan-'.$createdUkm->slug.'-2025-'.Str::random(4)),
                'description' => 'Pembekalan materi dasar, peningkatan kompetensi anggota, lokakarya intensif, dan bimbingan teknis.',
                'location' => $createdUkm->room_location,
                'event_date' => now()->addWeeks(2 + ($idx % 5)),
                'status' => 'upcoming',
                'is_paid' => false,
                'ticket_price' => 0,
                'ticket_url' => null,
                'image' => $createdUkm->cover_image,
            ]);

            $actLomba = Activity::create([
                'ukm_id' => $createdUkm->id,
                'period_id' => $periodCurrent->id,
                'title' => 'Partisipasi Kejuaraan Nasional & Lomba Prestasi '.$createdUkm->name,
                'category' => Activity::CATEGORY_LOMBA,
                'slug' => Str::slug('delegasi-lomba-'.$createdUkm->slug.'-'.Str::random(4)),
                'description' => 'Pengiriman kontingen delegasi mahasiswa dalam kompetisi bergengsi tingkat wilayah dan nasional.',
                'location' => 'Pusat Gelanggang Mahasiswa Jawa Barat',
                'event_date' => now()->subWeeks(3 + ($idx % 4)),
                'status' => 'completed',
                'is_paid' => false,
                'ticket_price' => 0,
                'ticket_url' => null,
                'image' => $createdUkm->cover_image,
            ]);

            $actPelaksanaan = Activity::create([
                'ukm_id' => $createdUkm->id,
                'period_id' => $periodCurrent->id,
                'title' => 'Penyelenggaraan Turnamen & Festival Siliwangi '.$createdUkm->name,
                'category' => Activity::CATEGORY_PELAKSANAAN_LOMBA,
                'slug' => Str::slug('event-akbar-'.$createdUkm->slug.'-'.Str::random(4)),
                'description' => 'Ajang unjuk kebolehan, kompetisi terbuka antarmahasiswa dan pelajar se-Jawa Barat bertaraf resmi.',
                'location' => 'Auditorium & Sport Center Siliwangi',
                'event_date' => now()->addDays(5 + ($idx % 7)),
                'status' => 'ongoing',
                'is_paid' => $isPaidEvent,
                'ticket_price' => $ticketPrice,
                'ticket_url' => null,
                'image' => $createdUkm->cover_image,
            ]);

            // Seed realistic documentation photos for activities so monitoring reflects active data
            if ($idx < 22) {
                $docPhotosPool = [
                    'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1517649763962-0c623266ddc0?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1000&q=80',
                ];

                $photoCount = 2 + ($idx % 3);
                for ($p = 0; $p < $photoCount; $p++) {
                    ActivityPhoto::create([
                        'activity_id' => $actLomba->id,
                        'photo_path' => $docPhotosPool[$p % count($docPhotosPool)],
                        'caption' => 'Dokumentasi resmi kontingen delegasi '.$createdUkm->name.' (Foto ke-'.($p + 1).')',
                        'order' => $p,
                    ]);
                }
            }

            if ($idx % 2 === 0 && $idx < 18) {
                ActivityPhoto::create([
                    'activity_id' => $actPelaksanaan->id,
                    'photo_path' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1000&q=80',
                    'caption' => 'Pelaksanaan pembukaan acara dan registrasi peserta festival '.$createdUkm->name,
                    'order' => 0,
                ]);
                ActivityPhoto::create([
                    'activity_id' => $actPelaksanaan->id,
                    'photo_path' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1000&q=80',
                    'caption' => 'Suasana panggung utama dan antusiasme audiens '.$createdUkm->name,
                    'order' => 1,
                ]);
            }

            // Seed realistic Funding Proposals with RAB and LPJ workflow
            if ($idx === 0) {
                // Proposal 1: Selesai dengan LPJ terverifikasi (Nominal disetujui lebih kecil dari usulan)
                $prop1 = FundingProposal::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'period_id' => $periodCurrent->id,
                    'activity_id' => $actLomba->id,
                    'title' => 'Bantuan Dana Partisipasi Kejurnas Taekwondo POMNAS 2025',
                    'description' => "Pengajuan Rencana Anggaran Biaya (RAB) akomodasi, transportasi kontingen atlet, pendaftaran atlet, dan asuransi tanding POMNAS.\nEstimasi awal: Rp 12.500.000",
                    'amount_requested' => 12500000,
                    'amount_approved' => 10000000, // Disesuaikan operator lebih kecil sesuai pagu
                    'status' => FundingProposal::STATUS_COMPLETED,
                    'lecturer_notes' => 'RAB telah diverifikasi dan disetujui oleh Pembina UKM. Rekomendasi prioritas prestasi POMNAS.',
                    'admin_notes' => 'Disetujui Operator Kemahasiswaan dengan rasionalisasi biaya transportasi darat Rp 10.000.000.',
                    'reviewed_by_lecturer_at' => now()->subDays(25),
                    'approved_by_admin_at' => now()->subDays(20),
                    'disbursed_at' => now()->subDays(18),
                    'realized_amount' => 9750000, // Realisasi LPJ aktual
                    'lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED,
                    'lpj_submitted_at' => now()->subDays(5),
                    'lpj_notes' => 'Laporan Pertanggungjawaban (LPJ) pelaksanaan lomba kejuaraan POMNAS. Total pengeluaran riil Rp 9.750.000 (sisa efisiensi Rp 250.000).',
                    'lpj_verified_at' => now()->subDays(2),
                    'lpj_verified_by' => $operator->id,
                    'lpj_verification_notes' => 'LPJ dan kuitansi kuitansi sah lengkap, telah diverifikasi dan dinyatakan rampung.',
                ]);

                FundingReceipt::create([
                    'funding_proposal_id' => $prop1->id,
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'title' => 'Tiket & Transportasi Kontingen Atlet',
                    'amount' => 5000000,
                    'receipt_date' => now()->subDays(15),
                    'receipt_file' => 'funding_receipts/sample_receipt.png',
                    'status' => FundingReceipt::STATUS_VERIFIED,
                    'verified_by' => $operator->id,
                    'verified_at' => now()->subDays(2),
                ]);

                FundingReceipt::create([
                    'funding_proposal_id' => $prop1->id,
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'title' => 'Biaya Pendaftaran Atlet & Penginapan',
                    'amount' => 4750000,
                    'receipt_date' => now()->subDays(14),
                    'receipt_file' => 'funding_receipts/sample_receipt2.png',
                    'status' => FundingReceipt::STATUS_VERIFIED,
                    'verified_by' => $operator->id,
                    'verified_at' => now()->subDays(2),
                ]);
            } elseif ($idx === 1) {
                // Proposal 2: Disetujui Operator Kemahasiswaan Lebih Besar dari usulan (subsidi turnamen)
                FundingProposal::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'period_id' => $periodCurrent->id,
                    'activity_id' => $actPelaksanaan->id,
                    'title' => 'Pengajuan Anggaran Siliwangi Badminton Open Cup 2025',
                    'description' => "Rencana Anggaran Biaya (RAB) sewa shuttlecock standar PBSI, piala/medali juara, serta honorarium wasit bersertifikat.\nUsulan anggaran: Rp 8.000.000",
                    'amount_requested' => 8000000,
                    'amount_approved' => 9500000, // Disesuaikan operator lebih besar karena cakupan open Se-Jabar
                    'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
                    'lecturer_notes' => 'Proposal turnamen sangat prospektif dan layak didukung penuh oleh universitas.',
                    'admin_notes' => 'Operator Kemahasiswaan menyetujui penambahan subsidi medali & hadiah pembinaan menjadi Rp 9.500.000.',
                    'reviewed_by_lecturer_at' => now()->subDays(10),
                    'approved_by_admin_at' => now()->subDays(4),
                    'disbursed_at' => now()->subDays(2),
                    'lpj_status' => FundingProposal::LPJ_STATUS_PENDING,
                    'realized_amount' => 9400000,
                    'lpj_submitted_at' => now()->subDay(),
                    'lpj_notes' => 'Turnamen telah selesai, kuitansi dan berkas LPJ siap diaudit oleh Bendahara dan Operator.',
                ]);
            } elseif ($idx === 2) {
                // Proposal 3: Masih dalam antrean verifikasi Pembina (tahap 1)
                FundingProposal::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'period_id' => $periodCurrent->id,
                    'activity_id' => $actPelatihan->id,
                    'title' => 'Pengajuan RAB Pelatihan Karawitan Sunda Mahasiswa',
                    'description' => 'Usulan dana honor narasumber maestro karawitan Sunda dan pemeliharaan alat gamelan.',
                    'amount_requested' => 4500000,
                    'status' => FundingProposal::STATUS_SUBMITTED,
                ]);
            } elseif ($idx === 3) {
                // Proposal 4: Sudah disetujui Pembina, menunggu telaah Operator Kemahasiswaan (tahap 2)
                FundingProposal::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'period_id' => $periodCurrent->id,
                    'activity_id' => $actLomba->id,
                    'title' => 'Usulan Bantuan Dana Delegasi Kejurda Petanque',
                    'description' => 'RAB pembelian set bola besi petanque standar FIPJP dan seragam tanding kontingen.',
                    'amount_requested' => 6000000,
                    'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                    'lecturer_notes' => 'Disetujui Pembina UKM untuk diteruskan ke Operator Kemahasiswaan Universitas.',
                    'reviewed_by_lecturer_at' => now()->subDays(2),
                ]);
            }

            // Sync advisors into pivot for Multi-Pembina support
            if ($createdUkm->advisor_id) {
                $createdUkm->advisors()->syncWithoutDetaching([$createdUkm->advisor_id]);
                $secondaryAdvisorId = ($createdUkm->advisor_id === $dosen1->id) ? $dosen2->id : $dosen1->id;
                $createdUkm->advisors()->syncWithoutDetaching([$secondaryAdvisorId]);
            }

            // Seed sample legal documents for all UKMs
            if ($createdUkm->leader_id) {
                UkmDocument::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'title' => 'SK Kepengurusan '.$createdUkm->name.' Periode '.$periodCurrent->name,
                    'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
                    'file_path' => 'documents/'.$createdUkm->slug.'/sk_kepengurusan.pdf',
                    'file_name' => 'SK_Pengurus_'.Str::slug($createdUkm->name).'.pdf',
                    'file_size' => 1024 * 512,
                    'file_type' => 'pdf',
                    'description' => 'Salinan resmi SK Pengesahan Ormawa dari Rektorat Universitas Siliwangi.',
                ]);

                UkmDocument::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'title' => 'AD/ART '.$createdUkm->name.' Hasil Mubes Ormawa',
                    'category' => UkmDocument::CATEGORY_AD_ART,
                    'file_path' => 'documents/'.$createdUkm->slug.'/ad_art.pdf',
                    'file_name' => 'AD_ART_'.Str::slug($createdUkm->name).'.pdf',
                    'file_size' => 1024 * 720,
                    'file_type' => 'pdf',
                    'description' => 'Anggaran Dasar dan Anggaran Rumah Tangga organisasi hasil musyawarah anggota.',
                ]);

                UkmDocument::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'title' => 'Rencana Program Kerja Tahunan '.$createdUkm->name.' '.$periodCurrent->name,
                    'category' => UkmDocument::CATEGORY_PROPOSAL,
                    'file_path' => 'documents/'.$createdUkm->slug.'/proker_tahunan.pdf',
                    'file_name' => 'Proker_'.Str::slug($createdUkm->name).'.pdf',
                    'file_size' => 1024 * 640,
                    'file_type' => 'pdf',
                    'description' => 'Kalender kegiatan dan estimasi anggaran program kerja tahunan.',
                ]);

                UkmDocument::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'title' => 'Surat Pengantar & Lembar Rekomendasi Dosen Pembina',
                    'category' => UkmDocument::CATEGORY_SURAT_PENGANTAR,
                    'file_path' => 'documents/'.$createdUkm->slug.'/rekomendasi_pembina.pdf',
                    'file_name' => 'Rekomendasi_Pembina_'.Str::slug($createdUkm->name).'.pdf',
                    'file_size' => 1024 * 280,
                    'file_type' => 'pdf',
                    'description' => 'Lembar kesediaan tertulis dan rekomendasi dosen pembimbing ormawa.',
                ]);
            }

            // Create Approval Logs
            if ($createdUkm->status === Ukm::STATUS_APPROVED_BY_LECTURER) {
                ApprovalLog::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'from_status' => Ukm::STATUS_DRAFT,
                    'to_status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
                    'action' => 'submit',
                    'notes' => 'Pengajuan berkas SK Kepengurusan, AD/ART, dan susunan pengurus ke dosen pembimbing.',
                    'created_at' => now()->subDays(3),
                ]);

                ApprovalLog::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->advisor_id,
                    'from_status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
                    'to_status' => Ukm::STATUS_APPROVED_BY_LECTURER,
                    'action' => 'lecturer_approve',
                    'notes' => 'Telah diperiksa berkas AD/ART dan susunan kepengurusan, direkomendasikan untuk divalidasi Kemahasiswaan.',
                    'created_at' => now()->subDay(),
                ]);
            } elseif ($createdUkm->status === Ukm::STATUS_PUBLISHED) {
                ApprovalLog::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->leader_id,
                    'from_status' => Ukm::STATUS_DRAFT,
                    'to_status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
                    'action' => 'submit',
                    'notes' => 'Pengajuan dokumen kepengurusan dan profil ke dosen pembimbing.',
                    'created_at' => now()->subDays(15),
                ]);

                ApprovalLog::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $createdUkm->advisor_id,
                    'from_status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
                    'to_status' => Ukm::STATUS_APPROVED_BY_LECTURER,
                    'action' => 'lecturer_approve',
                    'notes' => 'Struktur organisasi dan visi misi disetujui.',
                    'created_at' => now()->subDays(10),
                ]);

                ApprovalLog::create([
                    'ukm_id' => $createdUkm->id,
                    'user_id' => $admin->id,
                    'from_status' => Ukm::STATUS_APPROVED_BY_LECTURER,
                    'to_status' => Ukm::STATUS_PUBLISHED,
                    'action' => 'admin_publish',
                    'notes' => 'Divalidasi secara resmi dan dipublikasikan ke portal publik.',
                    'created_at' => now()->subDays(5),
                ]);
            }
        }

        // 7. Seed Campus Facilities (Rooms & Equipment)
        $mandala = Facility::create([
            'name' => 'Gedung Mandala (Auditorium Utama)',
            'slug' => 'gedung-mandala-auditorium-utama',
            'type' => Facility::TYPE_ROOM,
            'category' => 'Aula & Auditorium',
            'location' => 'Kampus 1 Mugarsari',
            'capacity' => 1000,
            'description' => 'Auditorium utama Universitas Siliwangi dengan panggung megah, sound system terintegrasi, ruang transit VIP, dan kapasitas hingga 1.000 kursi.',
            'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Wajib melampirkan surat permohonan resmi H-7 sebelum kegiatan. Wajib menjaga kebersihan dan dilarang merokok di dalam gedung.',
        ]);

        $pkm = Facility::create([
            'name' => 'Gedung PKM Lt. 2 (Pusat Kegiatan Mahasiswa)',
            'slug' => 'gedung-pkm-lt-2',
            'type' => Facility::TYPE_ROOM,
            'category' => 'Aula & Auditorium',
            'location' => 'Gedung PKM Lt. 2',
            'capacity' => 200,
            'description' => 'Aula serbaguna organisasi kemahasiswaan. Cocok untuk seminar mini, latihan kesenian, workshop, dan rapat akbar UKM.',
            'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Penggunaan maksimal hingga pukul 22:00 WIB. Kunci ruangan diambil di pos satpam PKM dengan meninggalkan KTM.',
        ]);

        $ruangRapat = Facility::create([
            'name' => 'Ruang Rapat Senat Gedung Rektorat Lt. 2',
            'slug' => 'ruang-rapat-senat-rektorat-lt-2',
            'type' => Facility::TYPE_ROOM,
            'category' => 'Ruang Rapat',
            'location' => 'Gedung Rektorat Lt. 2',
            'capacity' => 60,
            'description' => 'Ruang rapat representatif dengan meja bundar, AC central, mikrofon per meja rapat, dan proyektor presentasi.',
            'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Khusus untuk agenda resmi audiensi, pelantikan pengurus, atau rapat koordinasi bersama pimpinan kampus.',
        ]);

        $lapangan = Facility::create([
            'name' => 'Lapangan Olahraga Terbuka (Basket & Futsal)',
            'slug' => 'lapangan-olahraga-terbuka',
            'type' => Facility::TYPE_ROOM,
            'category' => 'Lapangan Olahraga',
            'location' => 'Kompleks Olahraga Kampus 1',
            'capacity' => 400,
            'description' => 'Lapangan outdoor dengan lantai sintetis berkualitas dan penerangan malam hari untuk turnamen atau latihan rutin.',
            'image' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Penggunaan malam hari harap konfirmasi teknisi kelistrikan. Wajib menjaga ketertiban umum.',
        ]);

        $sound = Facility::create([
            'name' => 'Sound System Portable 1000W + 2 Wireless Mic',
            'slug' => 'sound-system-portable-1000w',
            'type' => Facility::TYPE_EQUIPMENT,
            'category' => 'Audio Visual & Multimedia',
            'location' => 'Gudang Logistik Kemahasiswaan',
            'capacity' => null,
            'description' => 'Paket sound system aktif portabel lengkap dengan 2 unit wireless microphone, stand speaker, kabel jack, dan bluetooth receiver.',
            'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Wajib diperiksa bersama petugas saat pengambilan dan pengembalian. Kerusakan menjadi tanggung jawab peminjam.',
        ]);

        $proyektor = Facility::create([
            'name' => 'Proyektor Epson HD 4000 Lumens + Portable Screen',
            'slug' => 'proyektor-epson-hd-4000-lumens',
            'type' => Facility::TYPE_EQUIPMENT,
            'category' => 'Audio Visual & Multimedia',
            'location' => 'Biro Sarana & Prasarana',
            'capacity' => null,
            'description' => 'Proyektor tingkat kecerahan tinggi cocok untuk ruangan besar atau outdoor, dilengkapi layar proyektor lipat 100 inci dan kabel HDMI 15m.',
            'image' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Pengembalian maksimal 1x24 jam setelah acara berakhir.',
        ]);

        $tenda = Facility::create([
            'name' => 'Tenda Kerucut 3x3 Meter (Set 4 Unit)',
            'slug' => 'tenda-kerucut-3x3-meter',
            'type' => Facility::TYPE_EQUIPMENT,
            'category' => 'Perlengkapan Lapangan',
            'location' => 'Gudang Logistik Kemahasiswaan',
            'capacity' => null,
            'description' => 'Tenda kerucut putih tahan hujan dan panas untuk stand bazar UKM, posko pendaftaran, atau kepanitiaan outdoor.',
            'image' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'terms' => 'Pemasangan dan pembongkaran mandiri oleh panitia. Wajib dikeringkan sebelum dilipat.',
        ]);

        // Sample approved booking for Mandala (demonstrating conflict & calendar view)
        $firstUkm = Ukm::first();
        $leaderUser = $firstUkm?->leader ?? User::where('role', User::ROLE_MAHASISWA)->first();

        if ($firstUkm && $leaderUser) {
            FacilityBooking::create([
                'facility_id' => $mandala->id,
                'ukm_id' => $firstUkm->id,
                'user_id' => $leaderUser->id,
                'booking_code' => 'BK-'.now()->format('Ymd').'-SAMPLE',
                'purpose' => 'Seminar Akbar & Pelantikan Anggota Baru',
                'start_time' => now()->addDays(3)->setTime(8, 0),
                'end_time' => now()->addDays(3)->setTime(16, 0),
                'status' => FacilityBooking::STATUS_APPROVED,
                'borrower_name' => $leaderUser->name,
                'borrower_phone' => $leaderUser->phone ?? '081234567890',
                'admin_notes' => 'Disetujui. Harap berkoordinasi dengan petugas sound system Gedung Mandala.',
                'approved_by' => $admin->id,
                'approved_at' => now()->subDay(),
            ]);

            FacilityBooking::create([
                'facility_id' => $pkm->id,
                'ukm_id' => $firstUkm->id,
                'user_id' => $leaderUser->id,
                'booking_code' => 'BK-'.now()->format('Ymd').'-PEND1',
                'purpose' => 'Latihan Rutin Gabungan Divisi',
                'start_time' => now()->addDays(5)->setTime(13, 0),
                'end_time' => now()->addDays(5)->setTime(18, 0),
                'status' => FacilityBooking::STATUS_PENDING,
                'borrower_name' => $leaderUser->name,
                'borrower_phone' => $leaderUser->phone ?? '081234567890',
            ]);
        }

        // 8. Seed Open Recruitment States and Sample Applicants
        $recruitingUkms = Ukm::take(5)->get();
        foreach ($recruitingUkms as $rUkm) {
            $rUkm->update([
                'is_recruitment_open' => true,
                'recruitment_title' => 'Open Recruitment Calon Anggota '.$rUkm->name.' Periode 2026/2027',
                'recruitment_start_date' => now()->subDays(5),
                'recruitment_end_date' => now()->addDays(20),
                'recruitment_requirements' => "1. Mahasiswa aktif Universitas Siliwangi (Semester 1 - 4).\n2. Berkomitmen tinggi dan loyal terhadap organisasi.\n3. Bersedia mematuhi AD/ART dan kode etik organisasi.\n4. Siap berkontribusi aktif dalam program kerja.",
                'recruitment_contact' => '081234567890',
            ]);
        }

        $sampleUkm = $recruitingUkms->first();
        if ($sampleUkm) {
            $activePeriod = Period::where('is_active', true)->first();

            // Sample 1: Pending (Seleksi Berkas)
            UkmApplicant::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'name' => 'Dimas Aditya',
                'nim' => '230101050',
                'email' => 'dimas.aditya@student.unsil.ac.id',
                'phone' => '082111222333',
                'faculty' => 'Fakultas Teknik',
                'department' => 'Informatika',
                'semester' => 2,
                'division_preference' => 'Media & Publikasi',
                'reason' => 'Ingin mengasah kemampuan videografi dan desain visual organisasi kampus.',
                'status' => UkmApplicant::STATUS_PENDING,
            ]);

            // Sample 2: Interview Scheduled
            UkmApplicant::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'name' => 'Nabila Putri Anggraeni',
                'nim' => '230202080',
                'email' => 'nabila.putri@student.unsil.ac.id',
                'phone' => '085299887766',
                'faculty' => 'Fakultas Ekonomi dan Bisnis',
                'department' => 'Manajemen',
                'semester' => 2,
                'division_preference' => 'Hubungan Masyarakat',
                'reason' => 'Tertarik memperluas relasi dan mengasah kemampuan komunikasi publik serta kemitraan sponsorship.',
                'status' => UkmApplicant::STATUS_INTERVIEW,
                'interview_stage' => 'Wawancara & Minat Bakat',
                'interview_schedule' => now()->addDays(2)->setTime(10, 0),
                'interview_location' => 'Gedung PKM Ruang 204 / Google Meet',
                'interview_notes' => 'Harap mengenakan pakaian sopan rapi dan membawa portofolio pendukung jika ada.',
                'reviewed_at' => now()->subDay(),
            ]);

            // Sample 3: Accepted
            UkmApplicant::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'name' => 'Rizky Fadillah',
                'nim' => '220101015',
                'email' => 'rizky.fadillah@student.unsil.ac.id',
                'phone' => '087712345678',
                'faculty' => 'Fakultas Ilmu Kesehatan',
                'department' => 'Kesehatan Masyarakat',
                'semester' => 4,
                'division_preference' => 'Kaderisasi',
                'reason' => 'Memiliki pengalaman organisasi dan siap berkontribusi melatih adik-adik tingkat.',
                'status' => UkmApplicant::STATUS_ACCEPTED,
                'notes' => 'Lolos seleksi wawancara dengan nilai A. Diterima di Divisi Kaderisasi.',
                'reviewed_at' => now()->subDays(2),
            ]);

            // Sample 4: Rejected
            UkmApplicant::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'name' => 'Bagas Pratama',
                'nim' => '230303099',
                'email' => 'bagas.pratama@student.unsil.ac.id',
                'phone' => '089612345678',
                'faculty' => 'Fakultas Pertanian',
                'department' => 'Agroteknologi',
                'semester' => 2,
                'division_preference' => 'Logistik & Perlengkapan',
                'reason' => 'Ingin mengisi waktu luang kuliah dengan kegiatan kampus.',
                'status' => UkmApplicant::STATUS_REJECTED,
                'notes' => 'Kuota divisi yang dipilih telah terpenuhi. Tetap semangat berkarya.',
                'reviewed_at' => now()->subDays(3),
            ]);

            // 9. Seed Sample Financial Transactions & Member Dues
            UkmFinancialTransaction::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'user_id' => $leaderUser->id,
                'type' => UkmFinancialTransaction::TYPE_INCOME,
                'category' => 'Iuran Anggota',
                'title' => 'Penerimaan Iuran Kas Bulan September 2026',
                'amount' => 750000,
                'transaction_date' => now()->subDays(25)->toDateString(),
                'notes' => 'Terkumpul dari 15 anggota pengurus.',
            ]);

            UkmFinancialTransaction::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'user_id' => $leaderUser->id,
                'type' => UkmFinancialTransaction::TYPE_INCOME,
                'category' => 'Sponsor & Kemitraan',
                'title' => 'Sponsorship Minuman Energi Kejuaraan Internal',
                'amount' => 1500000,
                'transaction_date' => now()->subDays(15)->toDateString(),
                'notes' => 'Kemitraan event olahraga kampus.',
            ]);

            UkmFinancialTransaction::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'user_id' => $leaderUser->id,
                'type' => UkmFinancialTransaction::TYPE_EXPENSE,
                'category' => 'Konsumsi Rapat / Acara',
                'title' => 'Pembelian Snack & Makan Siang Rapat Kerja',
                'amount' => 350000,
                'transaction_date' => now()->subDays(12)->toDateString(),
                'notes' => 'Rapat kerja pembahasan proker tahunan.',
            ]);

            UkmFinancialTransaction::create([
                'ukm_id' => $sampleUkm->id,
                'period_id' => $activePeriod?->id,
                'user_id' => $leaderUser->id,
                'type' => UkmFinancialTransaction::TYPE_EXPENSE,
                'category' => 'Perlengkapan & ATK',
                'title' => 'Pembelian Kertas Sertifikat & Spidol Whiteboard',
                'amount' => 125000,
                'transaction_date' => now()->subDays(5)->toDateString(),
                'notes' => 'Kebutuhan administrasi sekretariat.',
            ]);

            // Seed sample member dues for sample UKM members
            $members = $sampleUkm->members()->take(3)->get();
            if ($members->isNotEmpty()) {
                // Due 1: Paid
                UkmMemberDue::create([
                    'ukm_id' => $sampleUkm->id,
                    'period_id' => $activePeriod?->id,
                    'organization_member_id' => $members->first()->id,
                    'title' => 'Iuran Kas Wajib Oktober 2026',
                    'amount' => 25000,
                    'due_date' => now()->addDays(5)->toDateString(),
                    'status' => UkmMemberDue::STATUS_PAID,
                    'paid_at' => now()->subDays(2),
                    'payment_method' => 'transfer_bank',
                    'recorded_by' => $leaderUser->id,
                ]);

                // Due 2 & 3: Unpaid
                foreach ($members->skip(1) as $mem) {
                    UkmMemberDue::create([
                        'ukm_id' => $sampleUkm->id,
                        'period_id' => $activePeriod?->id,
                        'organization_member_id' => $mem->id,
                        'title' => 'Iuran Kas Wajib Oktober 2026',
                        'amount' => 25000,
                        'due_date' => now()->addDays(5)->toDateString(),
                        'status' => UkmMemberDue::STATUS_UNPAID,
                        'notes' => 'Bisa transfer ke BCA atau tunai ke bendahara.',
                    ]);
                }
            }
        }
    }
}
