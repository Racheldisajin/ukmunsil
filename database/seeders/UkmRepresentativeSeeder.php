<?php

namespace Database\Seeders;

use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UkmRepresentativeSeeder extends Seeder
{
    /**
     * Seed 33 distinct student representative accounts, each dedicated
     * to one specific UKM at Universitas Siliwangi.
     */
    public function run(): void
    {
        $representatives = [
            1 => [
                'name' => 'Ahmad Farhan',
                'email' => 'mahasiswa@ukm.ac.id',
                'nip_nim' => '220102001',
                'phone' => '085712345678',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=200&q=80',
            ],
            2 => [
                'name' => 'Siti Nurhaliza',
                'email' => 'mahasiswa2@ukm.ac.id',
                'nip_nim' => '220102002',
                'phone' => '085798765432',
                'department' => 'Pendidikan Bahasa & Sastra (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80',
            ],
            3 => [
                'name' => 'Rian Pratama',
                'email' => 'mahasiswa3@ukm.ac.id',
                'nip_nim' => '230103003',
                'phone' => '085811223344',
                'department' => 'Pendidikan Seni Tari & Musik (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
            ],
            4 => [
                'name' => 'Dewi Lestari',
                'email' => 'mahasiswa4@ukm.ac.id',
                'nip_nim' => '230104004',
                'phone' => '085855667788',
                'department' => 'Manajemen Bisnis (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200&q=80',
            ],
            5 => [
                'name' => 'Bagas Wicaksono',
                'email' => 'mhs.karate@ukm.ac.id',
                'nip_nim' => '220102005',
                'phone' => '081234567005',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
            ],
            6 => [
                'name' => 'Annisa Rahmawati',
                'email' => 'mhs.softball@ukm.ac.id',
                'nip_nim' => '220102006',
                'phone' => '081234567006',
                'department' => 'Ilmu Keolahragaan (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
            ],
            7 => [
                'name' => 'Dimas Arya',
                'email' => 'mhs.spot@ukm.ac.id',
                'nip_nim' => '230102007',
                'phone' => '081234567007',
                'department' => 'Informatika & Desain Komunikasi (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=200&q=80',
            ],
            8 => [
                'name' => 'Reza Pratama',
                'email' => 'mhs.tarungderajat@ukm.ac.id',
                'nip_nim' => '220102008',
                'phone' => '081234567008',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&q=80',
            ],
            9 => [
                'name' => 'Cindy Claudia',
                'email' => 'mhs.tenismeja@ukm.ac.id',
                'nip_nim' => '230102009',
                'phone' => '081234567009',
                'department' => 'Akuntansi (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80',
            ],
            10 => [
                'name' => 'Ilham Saputra',
                'email' => 'mhs.kaniwata@ukm.ac.id',
                'nip_nim' => '220102010',
                'phone' => '081234567010',
                'department' => 'Agroteknologi (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80',
            ],
            11 => [
                'name' => 'Daniel Christian',
                'email' => 'mhs.pmk@ukm.ac.id',
                'nip_nim' => '220102011',
                'phone' => '081234567011',
                'department' => 'Teknik Sipil (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?auto=format&fit=crop&w=200&q=80',
            ],
            12 => [
                'name' => 'Kevin Sanjaya',
                'email' => 'mhs.senimusik@ukm.ac.id',
                'nip_nim' => '230102012',
                'phone' => '081234567012',
                'department' => 'Pendidikan Musik (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=200&q=80',
            ],
            13 => [
                'name' => 'Fajar Alfian',
                'email' => 'mhs.futsal@ukm.ac.id',
                'nip_nim' => '220102013',
                'phone' => '081234567013',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?auto=format&fit=crop&w=200&q=80',
            ],
            14 => [
                'name' => 'Bayu Setiawan',
                'email' => 'mhs.pencaksilat@ukm.ac.id',
                'nip_nim' => '220102014',
                'phone' => '081234567014',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80',
            ],
            15 => [
                'name' => 'Nabila Putri',
                'email' => 'mhs.protokol@ukm.ac.id',
                'nip_nim' => '230102015',
                'phone' => '081234567015',
                'department' => 'Ilmu Komunikasi (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80',
            ],
            16 => [
                'name' => 'Arya Wiguna',
                'email' => 'mhs.teater28@ukm.ac.id',
                'nip_nim' => '220102016',
                'phone' => '081234567016',
                'department' => 'Pendidikan Bahasa dan Sastra Indonesia (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1463453091185-61582044d556?auto=format&fit=crop&w=200&q=80',
            ],
            17 => [
                'name' => 'Hendra Kurnia',
                'email' => 'mhs.tinju@ukm.ac.id',
                'nip_nim' => '220102017',
                'phone' => '081234567017',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
            ],
            18 => [
                'name' => 'Wahyu Hidayat',
                'email' => 'mhs.pramuka@ukm.ac.id',
                'nip_nim' => '220102018',
                'phone' => '081234567018',
                'department' => 'Pendidikan Geografi (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
            ],
            19 => [
                'name' => 'Faisal Rahmat',
                'email' => 'mhs.kisi@ukm.ac.id',
                'nip_nim' => '230102019',
                'phone' => '081234567019',
                'department' => 'Ekonomi Syariah (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&q=80',
            ],
            20 => [
                'name' => 'Tommy Sugiarto',
                'email' => 'mhs.tenislapangan@ukm.ac.id',
                'nip_nim' => '220102020',
                'phone' => '081234567020',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80',
            ],
            21 => [
                'name' => 'Alifah Nurul',
                'email' => 'mhs.kim@ukm.ac.id',
                'nip_nim' => '230102021',
                'phone' => '081234567021',
                'department' => 'Pendidikan Biologi (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
            ],
            22 => [
                'name' => 'Bambang Pamungkas',
                'email' => 'mhs.sepakbola@ukm.ac.id',
                'nip_nim' => '220102022',
                'phone' => '081234567022',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?auto=format&fit=crop&w=200&q=80',
            ],
            23 => [
                'name' => 'Galih Permana',
                'email' => 'mhs.astronomi@ukm.ac.id',
                'nip_nim' => '230102023',
                'phone' => '081234567023',
                'department' => 'Pendidikan Fisika (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=200&q=80',
            ],
            24 => [
                'name' => 'Farah Amalia',
                'email' => 'mhs.ksrpmi@ukm.ac.id',
                'nip_nim' => '220102024',
                'phone' => '081234567024',
                'department' => 'Kesehatan Masyarakat (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80',
            ],
            25 => [
                'name' => 'Ridwan Kamil',
                'email' => 'mhs.pers@ukm.ac.id',
                'nip_nim' => '220102025',
                'phone' => '081234567025',
                'department' => 'Ilmu Politik & Pemerintahan (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80',
            ],
            26 => [
                'name' => 'Diananda Choirunisa',
                'email' => 'mhs.panahan@ukm.ac.id',
                'nip_nim' => '220102026',
                'phone' => '081234567026',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200&q=80',
            ],
            27 => [
                'name' => 'Rivan Nurmulki',
                'email' => 'mhs.voli@ukm.ac.id',
                'nip_nim' => '220102027',
                'phone' => '081234567027',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?auto=format&fit=crop&w=200&q=80',
            ],
            28 => [
                'name' => 'Sheila Dara',
                'email' => 'mhs.women@ukm.ac.id',
                'nip_nim' => '230102028',
                'phone' => '081234567028',
                'department' => 'Psikologi & Bimbingan Konseling (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80',
            ],
            29 => [
                'name' => 'Agus Harimurti',
                'email' => 'mhs.menwa@ukm.ac.id',
                'nip_nim' => '220102029',
                'phone' => '081234567029',
                'department' => 'Teknik Elektro (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80',
            ],
            30 => [
                'name' => 'Tiara Andini',
                'email' => 'mhs.psm@ukm.ac.id',
                'nip_nim' => '230102030',
                'phone' => '081234567030',
                'department' => 'Pendidikan Seni Musik (Semester 4)',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
            ],
            31 => [
                'name' => 'Sandiaga Maulana',
                'email' => 'mhs.petanque@ukm.ac.id',
                'nip_nim' => '220102031',
                'phone' => '081234567031',
                'department' => 'Pendidikan Jasmani (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&q=80',
            ],
            32 => [
                'name' => 'Chairul Tanjung',
                'email' => 'mhs.kopma@ukm.ac.id',
                'nip_nim' => '220102032',
                'phone' => '081234567032',
                'department' => 'Manajemen & Bisnis Koperasi (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80',
            ],
            33 => [
                'name' => 'Puan Maharani',
                'email' => 'mhs.blm@ukm.ac.id',
                'nip_nim' => '220102033',
                'phone' => '081234567033',
                'department' => 'Ilmu Hukum & Tata Negara (Semester 6)',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80',
            ],
        ];

        $allUkms = Ukm::orderBy('id')->get();
        $activePeriod = Period::where('is_active', true)->first();
        $pastPeriod = Period::where('name', '2024/2025')->first();

        if (! $pastPeriod) {
            $pastPeriod = Period::create([
                'name' => '2024/2025',
                'start_year' => 2024,
                'end_year' => 2025,
                'is_active' => false,
            ]);
        }

        // Previous period (2024/2025) historical contacts data for all 33 UKMs
        $pastNames = [
            1 => ['name' => 'Bima Arya Wijaya', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223301', 'nim' => '210102001'],
            2 => ['name' => 'Mega Nur Anggraini', 'dept' => 'Pendidikan Bahasa & Sastra', 'phone' => '085711223302', 'nim' => '210102002'],
            3 => ['name' => 'Gilang Ramadhan', 'dept' => 'Pendidikan Seni Musik', 'phone' => '085711223303', 'nim' => '210102003'],
            4 => ['name' => 'Putri Ayu Wandira', 'dept' => 'Manajemen Bisnis', 'phone' => '085711223304', 'nim' => '210102004'],
            5 => ['name' => 'Ilham Maulana', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223305', 'nim' => '210102005'],
            6 => ['name' => 'Dinda Kirana', 'dept' => 'Ilmu Keolahragaan', 'phone' => '085711223306', 'nim' => '210102006'],
            7 => ['name' => 'Arif Budiman', 'dept' => 'Teknik Informatika', 'phone' => '085711223307', 'nim' => '210102007'],
            8 => ['name' => 'Faisal Reza Akbar', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223308', 'nim' => '210102008'],
            9 => ['name' => 'Tania Paramitha', 'dept' => 'Akuntansi', 'phone' => '085711223309', 'nim' => '210102009'],
            10 => ['name' => 'Rangga Daniswara', 'dept' => 'Agroteknologi', 'phone' => '085711223310', 'nim' => '210102010'],
            11 => ['name' => 'Samuel Prasetya', 'dept' => 'Teknik Sipil', 'phone' => '085711223311', 'nim' => '210102011'],
            12 => ['name' => 'Aditya Pratama Putra', 'dept' => 'Pendidikan Seni Musik', 'phone' => '085711223312', 'nim' => '210102012'],
            13 => ['name' => 'Rizky Alamsyah', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223313', 'nim' => '210102013'],
            14 => ['name' => 'Joko Tri Pamungkas', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223314', 'nim' => '210102014'],
            15 => ['name' => 'Citra Anindya', 'dept' => 'Ilmu Komunikasi', 'phone' => '085711223315', 'nim' => '210102015'],
            16 => ['name' => 'Teguh Prakoso', 'dept' => 'Pendidikan Bahasa Indonesia', 'phone' => '085711223316', 'nim' => '210102016'],
            17 => ['name' => 'Doni Kusuma', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223317', 'nim' => '210102017'],
            18 => ['name' => 'Surya Gemilang', 'dept' => 'Pendidikan Geografi', 'phone' => '085711223318', 'nim' => '210102018'],
            19 => ['name' => 'Farid Hidayatullah', 'dept' => 'Ekonomi Syariah', 'phone' => '085711223319', 'nim' => '210102019'],
            20 => ['name' => 'Dwi Prasetyo', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223320', 'nim' => '210102020'],
            21 => ['name' => 'Saskia Larasati', 'dept' => 'Pendidikan Biologi', 'phone' => '085711223321', 'nim' => '210102021'],
            22 => ['name' => 'Bagus Hernowo', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223322', 'nim' => '210102022'],
            23 => ['name' => 'Zulfa Ramadhan', 'dept' => 'Pendidikan Fisika', 'phone' => '085711223323', 'nim' => '210102023'],
            24 => ['name' => 'Nurul Fauziah', 'dept' => 'Kesehatan Masyarakat', 'phone' => '085711223324', 'nim' => '210102024'],
            25 => ['name' => 'Dedi Iskandar', 'dept' => 'Ilmu Politik & Pemerintahan', 'phone' => '085711223325', 'nim' => '210102025'],
            26 => ['name' => 'Indah Permata Sari', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223326', 'nim' => '210102026'],
            27 => ['name' => 'Hendra Gunawan', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223327', 'nim' => '210102027'],
            28 => ['name' => 'Maya Anggraini', 'dept' => 'Bimbingan dan Konseling', 'phone' => '085711223328', 'nim' => '210102028'],
            29 => ['name' => 'Yudi Sudirman', 'dept' => 'Teknik Elektro', 'phone' => '085711223329', 'nim' => '210102029'],
            30 => ['name' => 'Rina Melati', 'dept' => 'Pendidikan Seni Musik', 'phone' => '085711223330', 'nim' => '210102030'],
            31 => ['name' => 'Asep Saepuloh', 'dept' => 'Pendidikan Jasmani', 'phone' => '085711223331', 'nim' => '210102031'],
            32 => ['name' => 'Kurnia Sandy', 'dept' => 'Manajemen Koperasi', 'phone' => '085711223332', 'nim' => '210102032'],
            33 => ['name' => 'Lestari Handayani', 'dept' => 'Ilmu Hukum', 'phone' => '085711223333', 'nim' => '210102033'],
        ];

        foreach ($allUkms as $index => $ukm) {
            $ukmNumber = $index + 1;
            $data = $representatives[$ukmNumber] ?? [
                'name' => 'Perwakilan '.$ukm->name,
                'email' => 'mhs.'.$ukm->slug.'@ukm.ac.id',
                'nip_nim' => '2201020'.str_pad((string) $ukmNumber, 2, '0', STR_PAD_LEFT),
                'phone' => '0812345670'.str_pad((string) $ukmNumber, 2, '0', STR_PAD_LEFT),
                'department' => 'Universitas Siliwangi',
                'avatar' => 'https://ui-avatars.com/api/?name='.urlencode($ukm->name).'&background=047857&color=fff',
            ];

            // 1. Create or update user as active student representative
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_MAHASISWA,
                    'nip_nim' => $data['nip_nim'],
                    'phone' => $data['phone'],
                    'department' => $data['department'],
                    'avatar' => $data['avatar'],
                ]
            );

            // Assign as exclusive active leader of this UKM (1 representative per UKM)
            $ukm->update(['leader_id' => $user->id]);

            // 2. Record in active period (2025/2026) representatives directory
            if ($activePeriod) {
                UkmPeriodRepresentative::updateOrCreate(
                    [
                        'period_id' => $activePeriod->id,
                        'ukm_id' => $ukm->id,
                    ],
                    [
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'nim' => $user->nip_nim,
                        'department' => $user->department,
                        'phone' => $user->phone,
                        'email' => $user->email,
                        'avatar' => $user->avatar,
                        'position' => 'Ketua / Penanggung Jawab UKM',
                        'notes' => 'Perwakilan aktif periode berjalan '.$activePeriod->name,
                    ]
                );
            }

            // 3. Record in past period (2024/2025) historical contacts directory
            if ($pastPeriod) {
                $pastData = $pastNames[$ukmNumber] ?? [
                    'name' => 'Demisioner '.$ukm->name,
                    'dept' => 'Universitas Siliwangi',
                    'phone' => '0857112233'.str_pad((string) $ukmNumber, 2, '0', STR_PAD_LEFT),
                    'nim' => '2101020'.str_pad((string) $ukmNumber, 2, '0', STR_PAD_LEFT),
                ];

                UkmPeriodRepresentative::updateOrCreate(
                    [
                        'period_id' => $pastPeriod->id,
                        'ukm_id' => $ukm->id,
                    ],
                    [
                        'user_id' => null, // Demisioner alumni
                        'name' => $pastData['name'],
                        'nim' => $pastData['nim'],
                        'department' => $pastData['dept'].' (Angkatan 2021)',
                        'phone' => $pastData['phone'],
                        'email' => strtolower(str_replace(' ', '.', $pastData['name'])).'@alumni.unsil.ac.id',
                        'instagram' => '@'.strtolower(str_replace(' ', '_', $pastData['name'])),
                        'avatar' => 'https://ui-avatars.com/api/?name='.urlencode($pastData['name']).'&background=1e293b&color=fff',
                        'position' => 'Ketua Umum Demisioner',
                        'notes' => 'Masa kepengurusan periode 2024/2025 (LPJ Diterima)',
                    ]
                );
            }
        }
    }
}
