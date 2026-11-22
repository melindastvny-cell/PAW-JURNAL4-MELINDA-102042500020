@extends('layouts.app')

@section('title', 'Pengumpulan & Penilaian Tugas - CeLOE LMS')

@section('content')
@php
    $list = $submissions ?? collect();
    $graded = $list->filter(function ($item) {
        return !is_null($item->nilai) && $item->nilai !== '';
    });
    $avgScore = $graded->count() > 0 ? round($graded->avg('nilai'), 2) : 0;
    $assignmentId = $assignment->id ?? request()->route('assignment') ?? 1;
    $course = $course ?? ($assignment->course ?? null);
    $courseCode = $course->kode_mk ?? $course->kode ?? null;
    $courseName = $course->nama_mk ?? $course->nama ?? null;
    $assignmentTitle = $assignment->judul ?? $assignment->title ?? 'Rekapitulasi Pengumpulan & Penilaian Mahasiswa';
    $assignmentDesc = $assignment->deskripsi ?? $assignment->description ?? null;
    $deadline = $assignment->deadline ?? $assignment->due_date ?? null;
    $backUrl = ($course && \Illuminate\Support\Facades\Route::has('courses.show'))
        ? route('courses.show', $course->id)
        : route('courses.index');
@endphp

<div style="margin-bottom: 1rem;">
    <a href="{{ $backUrl }}" class="btn btn-secondary btn-sm">
        &larr; Kembali ke Mata Kuliah
    </a>
</div>

<!-- Header Tugas & Tombol Export CSV -->
<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                @if($courseCode || $courseName)
                    <div style="font-size: 0.8125rem; font-weight: 700; color: var(--tel-red); margin-bottom: 0.25rem;">
                        {{ $courseCode ?? '' }} @if($courseCode && $courseName)&mdash;@endif {{ $courseName ?? '' }}
                    </div>
                @endif
                <h2 class="card-title" style="font-size: 1.3rem;">{{ $assignmentTitle }}</h2>
                @if($deadline)
                    <p class="card-subtitle" style="margin-top: 0.3rem;">
                        Batas Pengumpulan: <strong>{{ \Carbon\Carbon::parse($deadline)->translatedFormat('l, d F Y &bull; H:i') }} WIB</strong>
                    </p>
                @endif
            </div>

            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                @if(\Illuminate\Support\Facades\Route::has('assignments.submissions.exportCsv'))
                    <a href="{{ route('assignments.submissions.exportCsv', ['assignment' => $assignmentId]) }}" class="btn btn-primary btn-sm">
                        Export CSV
                    </a>
                @endif
                @if(\Illuminate\Support\Facades\Route::has('assignments.edit'))
                    <a href="{{ route('assignments.edit', ['assignment' => $assignmentId]) }}" class="btn btn-secondary btn-sm">
                        Edit Tugas
                    </a>
                @endif
            </div>
        </div>

        @if($assignmentDesc)
            <hr style="border: none; border-top: 1px solid var(--slate-200); margin: 1.25rem 0;">
            <div>
                <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-500); margin-bottom: 0.375rem;">
                    Petunjuk Penugasan
                </div>
                <p style="font-size: 0.875rem; color: var(--slate-700); white-space: pre-line;">{{ $assignmentDesc }}</p>
            </div>
        @endif
    </div>
</div>

<!-- Kartu Statistik & Rata-rata Nilai Otomatis -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-body">
            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--slate-500);">Total Pengumpulan</div>
            <div style="font-size: 1.75rem; font-weight: 800; color: var(--slate-900); margin-top: 0.25rem;">
                {{ $list->count() }}
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-body">
            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--slate-500);">Sudah Dinilai</div>
            <div style="font-size: 1.75rem; font-weight: 800; color: #059669; margin-top: 0.25rem;">
                {{ $graded->count() }}
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-body">
            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--slate-500);">Rata-rata Nilai</div>
            <div style="font-size: 1.75rem; font-weight: 800; color: var(--tel-red); margin-top: 0.25rem;">
                {{ $avgScore }}
            </div>
        </div>
    </div>
</div>

<!-- Tabel Rekapitulasi Pengumpulan & Penilaian Mahasiswa -->
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title" style="font-size: 1.0625rem;">Rekapitulasi Pengumpulan &amp; Penilaian Mahasiswa</h3>
            <p class="card-subtitle">Periksa jawaban mahasiswa, input nilai (0&ndash;100), dan berikan catatan masukan dosen.</p>
        </div>
    </div>

    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Status &amp; Nilai</th>
                        <th>Jawaban Teks</th>
                        <th style="min-width: 300px;">Penilaian Dosen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($list as $index => $submission)
                        @php
                            $studentName = $submission->user->name ?? ($submission->nama_mahasiswa ?? 'Mahasiswa #' . ($submission->user_id ?? ''));
                            $studentEmail = $submission->user->email ?? ($submission->email ?? '');
                            $studentNim = $submission->user->nomor_induk ?? ($submission->user->nim ?? ($submission->nim ?? '-'));
                            $answerText = (string) ($submission->jawaban ?? '');
                            $charCount = mb_strlen($answerText);
                            $hasScore = !is_null($submission->nilai) && $submission->nilai !== '';
                            $statusKelulusan = $submission->status_kelulusan ?? null;
                            $submittedTime = $submission->submitted_at ?? $submission->created_at ?? null;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div style="font-weight: 600; color: var(--slate-900);">{{ $studentName }}</div>
                                @if($studentEmail)
                                    <div style="font-size: 0.75rem; color: var(--slate-500);">{{ $studentEmail }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="code-pill">{{ $studentNim }}</span>
                            </td>
                            <td>
                                @if($hasScore)
                                    <div class="badge badge-green" style="font-weight: 700;">
                                        {{ $submission->nilai }} / 100
                                    </div>
                                    @if($statusKelulusan)
                                        <div style="font-size: 0.75rem; color: var(--slate-600); font-weight: 600;">
                                            {{ $statusKelulusan }}
                                        </div>
                                    @endif
                                @else
                                    <span class="badge badge-amber">Belum Dinilai</span>
                                @endif

                                @if($submittedTime)
                                    <div style="font-size: 0.75rem; color: var(--slate-500); margin-top: 0.2rem;">
                                        {{ \Carbon\Carbon::parse($submittedTime)->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($answerText !== '')
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        onclick="toggleSubmissionAnswer('sub-answer-{{ $submission->id ?? $index }}')"
                                    >
                                        &rarr; Lihat Jawaban ({{ $charCount }} Karakter)
                                    </button>
                                    <div id="sub-answer-{{ $submission->id ?? $index }}" style="display: none; margin-top: 0.5rem; padding: 0.75rem; background: var(--slate-50); border: 1px solid var(--slate-200); border-radius: var(--radius-md); font-size: 0.8125rem; color: var(--slate-800); white-space: pre-line; max-width: 340px;">
                                        {{ $answerText }}
                                    </div>
                                @else
                                    <span style="font-size: 0.75rem; color: var(--slate-400);">-</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('submissions.grade', ['submission' => $submission->id]) }}" style="display: flex; align-items: center; gap: 0.375rem; flex-wrap: wrap;">
                                    @csrf
                                    <input
                                        type="number"
                                        name="nilai"
                                        min="0"
                                        max="100"
                                        step="any"
                                        value="{{ old('nilai', $submission->nilai) }}"
                                        placeholder="Nilai (0-100)"
                                        class="form-control"
                                        style="width: 96px; padding: 0.375rem 0.5rem; font-size: 0.8125rem;"
                                        required
                                    >
                                    <input
                                        type="text"
                                        name="catatan_dosen"
                                        value="{{ old('catatan_dosen', $submission->catatan_dosen) }}"
                                        placeholder="Catatan dosen..."
                                        class="form-control"
                                        style="flex: 1; min-width: 120px; padding: 0.375rem 0.5rem; font-size: 0.8125rem;"
                                    >
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Simpan Nilai
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--slate-500);">
                                Belum ada pengumpulan tugas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleSubmissionAnswer(id) {
        const box = document.getElementById(id);
        if (!box) return;
        box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
    }
</script>
@endpush