<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => $password,
                'role' => 'dosen',
            ]
        );

        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => $password,
                'role' => 'mahasiswa',
            ]
        );

        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'siti@celoe.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => $password,
                'role' => 'mahasiswa',
            ]
        );

        $firstCourseId = null;

        if (Schema::hasTable('courses')) {
            $courses = [
                [
                    'kode_mk' => 'IF301',
                    'nama_mk' => 'Pengembangan Aplikasi Website',
                    'deskripsi' => 'Mata kuliah pengembangan aplikasi web modern menggunakan Laravel.',
                    'sks' => 4,
                    'semester' => 'Ganjil 2026/2027',
                    'dosen_id' => $dosen->id,
                ],
                [
                    'kode_mk' => 'IF204',
                    'nama_mk' => 'Basis Data Relasional',
                    'deskripsi' => 'Perancangan skema relasional, query SQL, dan optimasi basis data.',
                    'sks' => 3,
                    'semester' => 'Ganjil 2026/2027',
                    'dosen_id' => $dosen->id,
                ],
                [
                    'kode_mk' => 'IF402',
                    'nama_mk' => 'Arsitektur Layanan Awan',
                    'deskripsi' => 'Konsep komputasi awan, layanan terdistribusi, dan deployment aplikasi.',
                    'sks' => 3,
                    'semester' => 'Genap 2026/2027',
                    'dosen_id' => $dosen->id,
                ],
            ];

            foreach ($courses as $course) {
                $data = [];
                foreach ($course as $col => $val) {
                    if (Schema::hasColumn('courses', $col)) {
                        $data[$col] = $val;
                    }
                }

                if (!empty($data)) {
                    $key = Schema::hasColumn('courses', 'kode_mk')
                        ? ['kode_mk' => $course['kode_mk']]
                        : $data;

                    DB::table('courses')->updateOrInsert($key, $data);
                }
            }

            $firstCourseId = DB::table('courses')->orderBy('id')->value('id');
        }

        if (Schema::hasTable('assignments') && !is_null($firstCourseId)) {
            $rawAssignment = [
                'course_id' => $firstCourseId,
                'judul' => 'Tugas 1: Implementasi Middleware & Eloquent ORM',
                'deskripsi' => 'Jelaskan cara kerja Route Middleware untuk proteksi peran pengguna serta implementasi relasi Eloquent pada studi kasus CeLOE LMS.',
                'deadline' => now()->addDays(5),
            ];

            $assignmentData = [];
            foreach ($rawAssignment as $col => $val) {
                if (Schema::hasColumn('assignments', $col)) {
                    $assignmentData[$col] = $val;
                }
            }

            if (!empty($assignmentData)) {
                $assignmentId = DB::table('assignments')
                    ->where('course_id', $firstCourseId)
                    ->where('judul', $rawAssignment['judul'])
                    ->value('id')
                    ?? DB::table('assignments')->insertGetId($assignmentData);

                if (Schema::hasTable('submissions')) {
                    $submissions = [
                        [
                            'assignment_id' => $assignmentId,
                            'user_id' => $mahasiswa1->id,
                            'jawaban' => 'Middleware menyaring request HTTP sebelum masuk ke controller untuk memeriksa autentikasi dan role pengguna.',
                            'submitted_at' => now(),
                            'nilai' => 80,
                            'catatan_dosen' => 'Penjelasan sudah tepat dan terstruktur.',
                        ],
                        [
                            'assignment_id' => $assignmentId,
                            'user_id' => $mahasiswa2->id,
                            'jawaban' => 'Eloquent ORM mempermudah relasi antar model dan query basis data secara ekspresif.',
                            'submitted_at' => now(),
                            'nilai' => 90,
                            'catatan_dosen' => 'Sangat baik dan jelas.',
                        ],
                    ];

                    foreach ($submissions as $sub) {
                        $row = [];
                        foreach ($sub as $col => $val) {
                            if (Schema::hasColumn('submissions', $col)) {
                                $row[$col] = $val;
                            }
                        }

                        if (!empty($row)) {
                            DB::table('submissions')->updateOrInsert(
                                [
                                    'assignment_id' => $assignmentId,
                                    'user_id' => $sub['user_id'],
                                ],
                                $row
                            );
                        }
                    }
                }
            }
        }
    }
}