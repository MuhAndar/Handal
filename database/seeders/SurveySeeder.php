<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SurveyCategory;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;
use Illuminate\Support\Facades\DB;

class SurveySeeder extends Seeder
{
    /**
     * Seeder Instrumen Asesmen Mandiri (Bobot 70%)
     * Diselaraskan dengan Excel "INSTRUMEN -Indikator-SIMULASI HANDAL - 9 DES 2026.xlsx" (Sheet: Indikator).
     *
     * Catatan:
     * - Domain 1 (SDM & Literasi Digital): 6 indikator, skala poin 1, 2, 3, 4, 5
     * - Domain 2 (Infrastruktur Digital): 5 indikator, skala poin 0, 1, 2, 3, 5 (loncat dari 3 ke 5)
     * - Domain 3 (Keamanan Digital): 4 indikator, skala poin 1-5 (BYOD: 1, 3, 5)
     * - Domain 4 (Sosial Digital, 6 indikator) diambil melalui Survei Siswa (Bobot 30%) pada StudentSurveyQuestionSeeder.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SurveyQuestionOption::truncate();
        SurveyQuestion::truncate();
        SurveyCategory::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = [
            [
                'name' => 'SDM & Literasi Digital',
                'weight' => 1,
                'questions' => [
                    [
                        'text' => '% partisipasi warga sekolah mengikuti dan lulus pelatihan literasi digital / microskill',
                        'options' => [
                            ['score' => 1, 'text' => '< 20%'],
                            ['score' => 2, 'text' => '20–49%'],
                            ['score' => 3, 'text' => '50–69%'],
                            ['score' => 4, 'text' => '70–89%'],
                            ['score' => 5, 'text' => '≥ 90%'],
                        ]
                    ],
                    [
                        'text' => 'Partisipasi lomba digital / Bidang Teknologi',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak Pernah'],
                            ['score' => 2, 'text' => '1 Lokal'],
                            ['score' => 3, 'text' => '2 Lokal'],
                            ['score' => 4, 'text' => '1 Provinsi'],
                            ['score' => 5, 'text' => '≥ 1 Nasional'],
                        ]
                    ],
                    [
                        'text' => 'SDM background IT',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak Ada'],
                            ['score' => 2, 'text' => '1 Orang'],
                            ['score' => 3, 'text' => '2 Orang'],
                            ['score' => 4, 'text' => '3 Orang'],
                            ['score' => 5, 'text' => '4 Orang Atau Lebih'],
                        ]
                    ],
                    [
                        'text' => 'Komunitas / Grup Belajar / ekstrakurikuler Siswa bertemakan teknologi dan digital',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak Ada'],
                            ['score' => 2, 'text' => '1 Tema'],
                            ['score' => 3, 'text' => '2 Tema'],
                            ['score' => 4, 'text' => '3 Tema'],
                            ['score' => 5, 'text' => '4 Atau Lebih Tema'],
                        ]
                    ],
                    [
                        'text' => 'Pelatihan pengembangan SDM Internal di bidang TIK',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak ada'],
                            ['score' => 2, 'text' => 'Ada namun tak terjadwal'],
                            ['score' => 3, 'text' => 'Terjadwal dan terlaksana tiap semester'],
                            ['score' => 4, 'text' => 'Terjadwal dan terlaksana tiap bulan'],
                            ['score' => 5, 'text' => 'Terjadwal dan terlaksana tiap pekan'],
                        ]
                    ],
                    [
                        'text' => 'Tim teknis/dukungan IT',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak ada'],
                            ['score' => 2, 'text' => '1 Guru merangkap'],
                            ['score' => 3, 'text' => 'Beberapa guru merangkap tim'],
                            ['score' => 4, 'text' => 'Tim teknis Profesional dari eksternal'],
                            ['score' => 5, 'text' => 'Tim teknis Profesional di internal'],
                        ]
                    ],
                ]
            ],

            [
                'name' => 'Infrastruktur Digital',
                'weight' => 2,
                'questions' => [
                    [
                        'text' => 'Kehandalan Perangkat Komputer (DXDIAG / Performance & Functional Readiness)',
                        'options' => [
                            ['score' => 0, 'text' => 'Tidak ada Perangkat'],
                            ['score' => 1, 'text' => 'Kurang (Perlu Peremajaan) - Perangkat sering hang, OS tidak didukung pembaruan keamanan, atau gagal menjalankan perangkat lunak wajib kurikulum'],
                            ['score' => 2, 'text' => 'Cukup (Terbatas) - Terjadi jeda (lag) saat membuka lebih dari dua aplikasi, booting cukup lama, masih bisa untuk mengetik atau ujian daring ringan'],
                            ['score' => 3, 'text' => 'Baik (Memadai) - Aplikasi standar berjalan lancar, mampu multitasking ringan hingga menengah, pembaruan keamanan aktif, ujian berbasis komputer lancar'],
                            ['score' => 5, 'text' => 'Sangat Baik (Optimal) - Semua aplikasi kurikulum berjalan sangat lancar tanpa jeda, booting cepat, OS versi terbaru, siap AI / komputasi berat'],
                        ]
                    ],
                    [
                        'text' => 'Perangkat Lainnya (LCD Proyektor, Wifi Extender, Server, CCTV)',
                        'options' => [
                            ['score' => 0, 'text' => 'Tidak ada'],
                            ['score' => 1, 'text' => '1 perangkat terpenuhi'],
                            ['score' => 2, 'text' => '2 perangkat terpenuhi'],
                            ['score' => 3, 'text' => '3 perangkat terpenuhi'],
                            ['score' => 5, 'text' => 'Semua (4 perangkat terpenuhi: LCD Proyektor, Wifi Extender, Server, CCTV)'],
                        ]
                    ],
                    [
                        'text' => 'Rasio perangkat komputer per area (administrasi, guru, lab, ruang kelas, tambahan)',
                        'options' => [
                            ['score' => 0, 'text' => '1 area terpenuhi'],
                            ['score' => 1, 'text' => '2 area terpenuhi'],
                            ['score' => 2, 'text' => '3 area terpenuhi'],
                            ['score' => 3, 'text' => '4 area terpenuhi'],
                            ['score' => 5, 'text' => 'Semua (5 area terpenuhi: administrasi, guru, lab, ruang kelas, tambahan)'],
                        ]
                    ],
                    [
                        'text' => 'Ketersediaan internet stabil',
                        'options' => [
                            ['score' => 0, 'text' => 'Tidak ada'],
                            ['score' => 1, 'text' => 'Sering putus'],
                            ['score' => 2, 'text' => 'Cukup stabil'],
                            ['score' => 3, 'text' => 'Stabil (> 70%)'],
                            ['score' => 5, 'text' => 'Stabil + backup'],
                        ]
                    ],
                    [
                        'text' => 'Penggunaan LMS/e-learning',
                        'options' => [
                            ['score' => 0, 'text' => 'Tidak ada penggunaan LMS'],
                            ['score' => 1, 'text' => 'Hanya pada 1 Guru/Mapel yang menerapkan dengan inisiatif sendiri'],
                            ['score' => 2, 'text' => 'Beberapa Guru/Mapel menerapkan dengan inisiatif sendiri'],
                            ['score' => 3, 'text' => 'Mayoritas Guru / Mapel menerapkan E-Learning'],
                            ['score' => 5, 'text' => 'Kebijakan wajib implementasi E-Learning pada seluruh mata pelajaran dan guru'],
                        ]
                    ],
                ]
            ],

            [
                'name' => 'Keamanan Digital',
                'weight' => 3,
                'questions' => [
                    [
                        'text' => 'Kebijakan pembatasan penggunaan perangkat elektronik sendiri (BYOD)',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak ada kebijakan tertulis'],
                            ['score' => 3, 'text' => 'Ada Kebijakan Tertulis terkait Pembatasan BYOD'],
                            ['score' => 5, 'text' => 'Ada kebijakan tertulis terkait pembatasan BYOD disertai dengan pengawasan'],
                        ]
                    ],
                    [
                        'text' => 'Analisa Riwayat Komputer (Persentase bebas konten negatif)',
                        'options' => [
                            ['score' => 1, 'text' => '20% tidak ada konten negatif'],
                            ['score' => 2, 'text' => '40% tidak ada konten negatif'],
                            ['score' => 3, 'text' => '60% tidak ada konten negatif'],
                            ['score' => 4, 'text' => '80% tidak ada konten negatif'],
                            ['score' => 5, 'text' => '90% tidak ada konten negatif'],
                        ]
                    ],
                    [
                        'text' => 'Penerapan Keamanan Lainnya (2FA Akun Sekolah, Basic Antivirus, OS Up-to-date, Firewall, TTE)',
                        'options' => [
                            ['score' => 1, 'text' => '1 aspek keamanan diterapkan'],
                            ['score' => 2, 'text' => '2 aspek keamanan diterapkan'],
                            ['score' => 3, 'text' => '3 aspek keamanan diterapkan'],
                            ['score' => 4, 'text' => '4 aspek keamanan diterapkan'],
                            ['score' => 5, 'text' => 'Semua (5 aspek diterapkan: 2FA, Antivirus, OS up-to-date, Firewall, TTE)'],
                        ]
                    ],
                    [
                        'text' => 'Backup data & Penanganan Insiden',
                        'options' => [
                            ['score' => 1, 'text' => 'Tidak ada sistem backup'],
                            ['score' => 2, 'text' => 'Terdapat backup namun hanya berupa backup pribadi'],
                            ['score' => 3, 'text' => 'Terdapat local backup oleh sekolah'],
                            ['score' => 4, 'text' => 'Terdapat local dan cloud backup seluruh sistem sekolah'],
                            ['score' => 5, 'text' => 'Terdapat local dan cloud backup seluruh sistem sekolah & penanganan insiden'],
                        ]
                    ],
                ]
            ],
        ];

        foreach ($data as $cat) {
            $category = SurveyCategory::create([
                'name' => $cat['name'],
                'weight' => $cat['weight'],
            ]);

            foreach ($cat['questions'] as $qIndex => $q) {
                $question = $category->questions()->create([
                    'question_text' => $q['text'],
                    'type' => 'mcq',
                    'weight' => $qIndex + 1,
                ]);

                foreach ($q['options'] as $opt) {
                    $question->options()->create([
                        'option_text' => $opt['text'],
                        'score_value' => $opt['score'],
                    ]);
                }
            }
        }
    }
}
