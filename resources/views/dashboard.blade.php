@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $user = Auth::user();
    $isDosen = method_exists($user, 'isDosen') ? $user->isDosen() : (($user->role ?? '') === 'dosen');
    $isMahasiswa = method_exists($user, 'isMahasiswa') ? $user->isMahasiswa() : (($user->role ?? '') === 'mahasiswa');
    $courseList = $courses ?? collect();
@endphp

<!-- Sapaan Dashboard Ringkas -->
<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.625rem; font-weight: 700; color: var(--slate-900); margin: 0 0 0.375rem 0; letter-spacing: -0.01em;">
        Selamat Datang, {{ $user->name ?? 'Pengguna' }}
    </h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin: 0;">
        Ringkasan pembelajaran CeLOE LMS Telkom University &bull; Semester Ganjil 2026/2027
    </p>
</div>

<!-- Ringkasan Statistik Flat -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    @if($isDosen)
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Mata Kuliah Diampu
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ $stats['total_courses'] ?? 0 }}
            </div>
        </div>
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Mahasiswa Aktif
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ $stats['total_students'] ?? 0 }}
            </div>
        </div>
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Menunggu Persetujuan
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: {{ ($stats['pending_approvals'] ?? 0) > 0 ? 'var(--tel-red)' : 'var(--slate-900)' }};">
                {{ $stats['pending_approvals'] ?? 0 }}
            </div>
        </div>
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Total Materi &amp; Tugas
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ ($stats['total_materials'] ?? 0) + ($stats['total_assignments'] ?? 0) }}
            </div>
        </div>
    @else
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Mata Kuliah Diikuti
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ $stats['enrolled_courses'] ?? 0 }}
            </div>
        </div>
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Total Materi
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ $stats['total_materials'] ?? 0 }}
            </div>
        </div>
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Total Tugas
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ $stats['total_assignments'] ?? 0 }}
            </div>
        </div>
        <div class="card" style="margin: 0; padding: 1.25rem;">
            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.5rem;">
                Tugas Dikumpulkan
            </div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900);">
                {{ $stats['submitted_count'] ?? 0 }}
            </div>
        </div>
    @endif
</div>

<!-- Layout Dua Kolom -->
<div style="display: grid; grid-template-columns: 2fr 1.2fr; gap: 1.5rem; align-items: start;">
    <!-- Kolom Kiri: Daftar Mata Kuliah -->
    <div>
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header" style="border-bottom: 1px solid var(--slate-200); padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 class="card-title" style="margin: 0; font-size: 1.125rem;">
                        {{ $isMahasiswa ? 'Mata Kuliah Saya' : 'Mata Kuliah yang Diampu' }}
                    </h2>
                    <div class="card-subtitle">
                        {{ $courseList->count() }} mata kuliah terdaftar pada akun Anda
                    </div>
                </div>
                @if($isDosen && \Illuminate\Support\Facades\Route::has('courses.create'))
                    <a href="{{ route('courses.create') }}" class="btn btn-primary btn-sm">
                        + Tambah Mata Kuliah
                    </a>
                @elseif($isMahasiswa && \Illuminate\Support\Facades\Route::has('courses.index'))
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm" style="color: var(--tel-red); font-weight: 600;">
                        Jelajahi Katalog &rarr;
                    </a>
                @endif
            </div>

            <div style="padding: 0 1.5rem;">
                @forelse($courseList as $course)
                    @php
                        $courseUrl = \Illuminate\Support\Facades\Route::has('courses.show')
                            ? route('courses.show', $course->id)
                            : (\Illuminate\Support\Facades\Route::has('courses.index') ? route('courses.index') : '#');
                        $materialsCount = $course->materials_count ?? (method_exists($course, 'materials') ? $course->materials->count() : 0);
                        $assignmentsCount = $course->assignments_count ?? (method_exists($course, 'assignments') ? $course->assignments->count() : 0);
                    @endphp
                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--slate-200); display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px;">
                            <a href="{{ $courseUrl }}" style="color: var(--slate-900); font-weight: 600; text-decoration: none; font-size: 0.9375rem; display: block; margin-bottom: 0.25rem;">
                                {{ $course->nama_mk ?? ($course->nama ?? 'Mata Kuliah') }}
                            </a>
                            <div style="font-size: 0.8125rem; color: var(--slate-500);">
                                <span style="font-weight: 500; color: var(--slate-700);">{{ $course->kode_mk ?? ($course->kode ?? '-') }}</span>
                                &bull; {{ $course->sks ?? '-' }} SKS
                                &bull; {{ $course->dosen->name ?? 'Dosen Belum Ditentukan' }}
                            </div>
                            <div style="font-size: 0.75rem; color: var(--slate-400); margin-top: 0.25rem;">
                                {{ $materialsCount }} materi &bull; {{ $assignmentsCount }} tugas
                            </div>
                        </div>
                        <div>
                            <a href="{{ $courseUrl }}" class="btn btn-secondary btn-sm" style="color: var(--tel-red); font-weight: 600;">
                                Buka
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="padding: 2rem 0; text-align: center; color: var(--slate-500); font-size: 0.875rem;">
                        Belum ada data mata kuliah yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Tugas Mendatang & Pengumuman -->
    <div>
        <!-- Tugas Mendatang -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header" style="border-bottom: 1px solid var(--slate-200); padding: 1.25rem 1.5rem;">
                <h3 class="card-title" style="margin: 0; font-size: 1rem;">
                    Tugas Mendatang
                </h3>
                <div class="card-subtitle">
                    Batas waktu dan status penugasan
                </div>
            </div>

            <div style="padding: 0 1.5rem;">
                @if(isset($upcomingAssignments) && $upcomingAssignments->isNotEmpty())
                    @foreach($upcomingAssignments as $assignment)
                        @php
                            $assignmentUrl = \Illuminate\Support\Facades\Route::has('courses.show') && isset($assignment->course_id)
                                ? route('courses.show', $assignment->course_id)
                                : (\Illuminate\Support\Facades\Route::has('courses.index') ? route('courses.index') : '#');
                        @endphp
                        <div style="padding: 0.875rem 0; border-bottom: 1px solid var(--slate-200);">
                            <a href="{{ $assignmentUrl }}" style="color: var(--slate-900); font-weight: 600; text-decoration: none; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">
                                {{ $assignment->judul ?? 'Tugas' }}
                            </a>
                            <div style="font-size: 0.8125rem; color: var(--slate-500); margin-bottom: 0.25rem;">
                                {{ $assignment->course->nama_mk ?? '-' }}
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem;">
                                <span style="color: var(--slate-500);">
                                    Tenggat: {{ !empty($assignment->deadline) ? \Illuminate\Support\Carbon::parse($assignment->deadline)->translatedFormat('d M Y, H:i') : '-' }}
                                </span>
                                @if($isMahasiswa)
                                    @if(isset($assignment->submissions) && $assignment->submissions->isNotEmpty())
                                        <span style="color: #059669; font-weight: 600;">Sudah dikumpulkan</span>
                                    @elseif(method_exists($assignment, 'isOverdue') && $assignment->isOverdue())
                                        <span style="color: var(--tel-red); font-weight: 600;">Terlewat</span>
                                    @else
                                        <span style="color: #d97706; font-weight: 600;">Belum dikumpulkan</span>
                                    @endif
                                @elseif($isDosen)
                                    <span style="color: var(--slate-600); font-weight: 500;">
                                        {{ $assignment->submissions_count ?? 0 }} pengumpulan
                                    </span>
                                @else
                                    <span style="color: var(--slate-600);">
                                        {{ $assignment->course->kode_mk ?? '-' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div style="padding: 1.5rem 0; text-align: center; color: var(--slate-500); font-size: 0.8125rem;">
                        Tidak ada tugas mendatang.
                    </div>
                @endif
            </div>
        </div>

        <!-- Pengumuman Perkuliahan -->
        @if(!empty($announcements))
            <div class="card" style="margin-bottom: 1.5rem;">
                <div class="card-header" style="border-bottom: 1px solid var(--slate-200); padding: 1.25rem 1.5rem;">
                    <h3 class="card-title" style="margin: 0; font-size: 1rem;">
                        Pengumuman Perkuliahan
                    </h3>
                    <div class="card-subtitle">
                        Informasi akademik CeLOE Telkom University
                    </div>
                </div>

                <div style="padding: 0 1.5rem;">
                    @foreach($announcements as $announcement)
                        <div style="padding: 0.875rem 0; border-bottom: 1px solid var(--slate-200);">
                            <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 0.5rem; margin-bottom: 0.25rem;">
                                <span style="font-size: 0.75rem; font-weight: 600; color: var(--tel-red);">
                                    {{ $announcement['kategori'] ?? 'Akademik' }}
                                </span>
                                <span style="font-size: 0.75rem; color: var(--slate-400);">
                                    {{ $announcement['tanggal'] ?? '' }}
                                </span>
                            </div>
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--slate-900); margin-bottom: 0.25rem;">
                                {{ $announcement['judul'] ?? '' }}
                            </div>
                            <div style="font-size: 0.8125rem; color: var(--slate-600); line-height: 1.4;">
                                {{ $announcement['isi'] ?? '' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection