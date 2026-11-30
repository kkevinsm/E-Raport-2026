<?php

namespace Database\Seeders;

use App\Models\CapaianPembelajaran;
use App\Models\Course;
use App\Models\Major;
use App\Models\Score;
use App\Models\ScoreCategory;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PortfolioDemoSeeder extends Seeder
{
    /**
     * Seed comprehensive demo accounts & dummy academic data for portfolio showcase.
     */
    public function run(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.users DROP CONSTRAINT IF EXISTS users_role_check');
        }

        $demoPassword = Hash::make('demo123');

        // 1. Akun Admin ke-2 (khusus Demo Portfolio)
        User::updateOrCreate(
            ['username' => 'demo.admin'],
            [
                'name' => 'Admin Demo Portfolio',
                'password' => $demoPassword,
                'role' => 'admin',
                'nbm' => '1000001',
                'position' => 'Administrator Demo',
                'gender' => 'Laki-laki',
                'date_of_birth' => '1992-04-15',
                'address' => 'Jl. Pendidikan No. 1, Sidoarjo',
                'phone_number' => '081234567801',
            ]
        );

        // 2. Pastikan 4 Jurusan tersedia
        $majorSpecs = [
            'TKR'  => 'Teknik Kendaraan Ringan',
            'DKV'  => 'Desain Komunikasi Visual',
            'TITL' => 'Teknik Instalasi Tenaga Listrik',
            'TPM'  => 'Teknik Pemesinan',
        ];

        $majors = [];
        foreach ($majorSpecs as $code => $name) {
            $majors[$code] = Major::firstOrCreate(['name_major' => $name]);
        }

        // 3. Kategori Nilai Standar
        $categories = [];
        foreach (['Tugas', 'UTS', 'UAS', 'Praktik'] as $catName) {
            $categories[$catName] = ScoreCategory::firstOrCreate(['name' => $catName]);
        }

        // 4. Akun Guru (termasuk demo.guru utama)
        $guruData = [
            'demo.guru' => ['name' => 'Budi Santoso, S.Pd.', 'nbm' => '2000001', 'position' => 'Guru Produktif', 'gender' => 'Laki-laki'],
            'guru.dkv'  => ['name' => 'Siti Rahmawati, S.Sn.', 'nbm' => '2000002', 'position' => 'Guru DKV', 'gender' => 'Perempuan'],
            'guru.titl' => ['name' => 'Ahmad Fauzi, S.T.', 'nbm' => '2000003', 'position' => 'Guru TITL', 'gender' => 'Laki-laki'],
            'guru.tpm'  => ['name' => 'Hendra Wijaya, S.T.', 'nbm' => '2000004', 'position' => 'Guru TPM', 'gender' => 'Laki-laki'],
        ];

        $gurus = [];
        foreach ($guruData as $username => $info) {
            $gurus[$username] = User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $info['name'],
                    'password' => $demoPassword,
                    'role' => 'guru',
                    'nbm' => $info['nbm'],
                    'position' => $info['position'],
                    'gender' => $info['gender'],
                    'date_of_birth' => '1988-08-17',
                    'address' => 'Sidoarjo, Jawa Timur',
                    'phone_number' => '081234567890',
                ]
            );
        }

        // 5. Mata Pelajaran di Kelas 10, 11, 12 (Semester 1 & 2) untuk semua jurusan
        $courseSpecs = [
            ['name' => 'Dasar Teknik Otomotif',       'grade' => '10', 'semester' => '1', 'major' => 'TKR',  'guru' => 'demo.guru'],
            ['name' => 'Desain Grafis Dasar',         'grade' => '10', 'semester' => '1', 'major' => 'DKV',  'guru' => 'guru.dkv'],
            ['name' => 'Dasar Kelistrikan',           'grade' => '10', 'semester' => '2', 'major' => 'TITL', 'guru' => 'guru.titl'],
            ['name' => 'Gambar Teknik Mesin',         'grade' => '10', 'semester' => '2', 'major' => 'TPM',  'guru' => 'guru.tpm'],

            ['name' => 'Pemeliharaan Mesin Ringan',   'grade' => '11', 'semester' => '1', 'major' => 'TKR',  'guru' => 'demo.guru'],
            ['name' => 'Desain Publikasi & Layout',   'grade' => '11', 'semester' => '1', 'major' => 'DKV',  'guru' => 'guru.dkv'],
            ['name' => 'Instalasi Penerangan Listrik','grade' => '11', 'semester' => '2', 'major' => 'TITL', 'guru' => 'guru.titl'],
            ['name' => 'Teknik Pemesinan Bubut',      'grade' => '11', 'semester' => '2', 'major' => 'TPM',  'guru' => 'guru.tpm'],

            ['name' => 'Sistem Kelistrikan Otomotif', 'grade' => '12', 'semester' => '1', 'major' => 'TKR',  'guru' => 'demo.guru'],
            ['name' => 'Produksi Media & Branding',   'grade' => '12', 'semester' => '1', 'major' => 'DKV',  'guru' => 'guru.dkv'],
            ['name' => 'Instalasi Motor Listrik',     'grade' => '12', 'semester' => '2', 'major' => 'TITL', 'guru' => 'guru.titl'],
            ['name' => 'Pemrograman CNC Lanjut',      'grade' => '12', 'semester' => '2', 'major' => 'TPM',  'guru' => 'guru.tpm'],
        ];

        $coursesByGradeMajor = [];
        foreach ($courseSpecs as $spec) {
            $course = Course::firstOrCreate(
                [
                    'name'          => $spec['name'],
                    'grade'         => $spec['grade'],
                    'semester'      => $spec['semester'],
                    'major_id'      => $majors[$spec['major']]->id,
                    'academic_year' => '2025/2026',
                ]
            );

            // Kaitkan ke guru jurusan & juga demo.guru agar semua mapel bisa dicoba di akun demo.guru
            $teacherIds = array_unique([
                $gurus['demo.guru']->id,
                $gurus[$spec['guru']]->id,
            ]);
            $course->teachers()->syncWithoutDetaching($teacherIds);

            $coursesByGradeMajor[$spec['grade'] . '_' . $spec['major']][] = $course;
        }

        // 6. 24 Siswa Dummy tersebar di Kelas 10, 11, 12 & 4 Jurusan (2026001 = akun demo Siswa)
        $studentNames = [
            'Andi Pratama', 'Nadia Putri', 'Rizky Ramadhan', 'Aulia Zahra',
            'Bagas Saputra', 'Dewi Lestari', 'Fajar Nugroho', 'Salsa Bila',
            'Dimas Prakoso', 'Citra Kirana', 'Ilham Maulana', 'Putri Ayu',
            'Reza Pahlevi', 'Nabila Khansa', 'Yoga Aditya', 'Intan Permata',
            'Hafiz Alfarizi', 'Rani Oktavia', 'Galih Setiawan', 'Maya Sari',
            'Arif Hidayat', 'Tiara Ananda', 'Bayu Kurniawan', 'fitri Handayani',
        ];

        $grades = ['10', '11', '12'];
        $majorCodes = ['DKV', 'TKR', 'TITL', 'TPM'];
        $idx = 0;

        foreach ($grades as $grade) {
            foreach ($majorCodes as $code) {
                for ($n = 1; $n <= 2; $n++) {
                    $nis = '2026' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);
                    $name = ucwords($studentNames[$idx % count($studentNames)]);
                    $gender = ($idx % 2 === 0) ? 'Laki-laki' : 'Perempuan';

                    $user = User::updateOrCreate(
                        ['username' => $nis],
                        [
                            'name'     => $name,
                            'password' => $demoPassword,
                            'role'     => 'student',
                        ]
                    );

                    $student = Student::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'nis'           => $nis,
                            'nisn'          => '008' . str_pad((string) ($idx + 100001), 7, '0', STR_PAD_LEFT),
                            'class_name'    => $grade . ' ' . $code . ' 1',
                            'school_year'   => 2026,
                            'id_majors'     => $majors[$code]->id,
                            'gender'        => $gender,
                            'date_of_birth' => '2009-05-12',
                            'name_parent'   => 'Orang Tua ' . $name,
                            'address'       => 'Jl. Merdeka No. ' . ($idx + 10) . ', Sidoarjo',
                            'phone_number'  => '0856' . str_pad((string) ($idx + 10000001), 8, '0', STR_PAD_LEFT),
                        ]
                    );

                    // Enrol ke mata pelajaran sesuai kelas & jurusan
                    $matchingCourses = $coursesByGradeMajor[$grade . '_' . $code] ?? [];
                    foreach ($matchingCourses as $course) {
                        $student->courses()->syncWithoutDetaching([$course->id]);

                        $baseScore = 78 + (($idx * 3) % 17);
                        $offsets = ['Tugas' => 4, 'UTS' => 0, 'UAS' => 2, 'Praktik' => 6];
                        foreach ($categories as $catName => $category) {
                            $val = min(98, $baseScore + ($offsets[$catName] ?? 0));
                            Score::updateOrCreate(
                                [
                                    'student_id'        => $student->id,
                                    'course_id'         => $course->id,
                                    'score_category_id' => $category->id,
                                ],
                                ['score' => $val]
                            );
                        }

                        CapaianPembelajaran::updateOrCreate(
                            [
                                'student_id' => $student->id,
                                'course_id'  => $course->id,
                            ],
                            [
                                'description' => 'Menunjukkan pemahaman yang sangat baik pada kompetensi ' . $course->name . ' serta mampu menerapkan praktik kerja dengan teliti.',
                            ]
                        );
                    }

                    $idx++;
                }
            }
        }
    }
}
