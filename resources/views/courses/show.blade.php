@extends('layouts.app')

@section('title', $course->kode_mk . ' — ' . $course->nama_mk)

@section('content')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm">
        <span>&larr;</span> Kembali ke Katalog Mata Kuliah
    </a>
</div>

<!-- Course Header Hero Card -->
<div class="card" style="margin-bottom: 1.75rem;">
    <div class="card-body" style="padding: 1.75rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem;">
                <span style="font-weight: 700; color: var(--slate-800); font-size: 0.9375rem;">{{ $course->kode_mk }}</span>
                <span style="color: var(--slate-400);">&bull;</span>
                <span style="color: var(--slate-600);">{{ $course->sks }} SKS</span>
                <span style="color: var(--slate-400);">&bull;</span>
                <span style="color: var(--slate-600);">{{ $course->semester }}</span>
            </div>

            @if(Auth::user()->isDosen())
                <div style="display: flex; gap: 0.375rem;">
                    @if(\Illuminate\Support\Facades\Route::has('courses.edit'))
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-secondary btn-sm">
                            Edit Informasi Kelas
                        </a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('courses.destroy'))
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini secara permanen?');" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); margin-bottom: 0.75rem; line-height: 1.3;">
            {{ $course->nama_mk }}
        </h1>

        <p style="font-size: 0.9375rem; color: var(--slate-600); line-height: 1.6; margin-bottom: 1.25rem;">
            {{ $course->deskripsi ?: 'Belum ada silabus atau deskripsi mata kuliah yang ditambahkan.' }}
        </p>

        <div style="padding-top: 1rem; border-top: 1px solid var(--slate-100); display: flex; flex-wrap: wrap; gap: 1.5rem; font-size: 0.8125rem; color: var(--slate-500);">
            <div><strong>Dosen Pengampu:</strong> {{ $course->dosen->name ?? 'Belum Ditentukan' }} ({{ $course->dosen->email ?? '-' }})</div>
            @if(Auth::user()->isDosen())
                <div><strong>Mahasiswa Aktif:</strong> {{ $course->approvedStudents->count() }} Orang</div>
                <div><strong>Menunggu Persetujuan:</strong> <span style="color: {{ $course->pendingStudents->count() > 0 ? 'var(--tel-red)' : 'inherit' }}; font-weight: 600;">{{ $course->pendingStudents->count() }} Pengajuan</span></div>
                <div><strong>Total Materi:</strong> {{ $course->materials->count() }} Bab</div>
                <div><strong>Total Tugas:</strong> {{ $course->assignments->count() }} Tugas</div>
            @elseif(isset($enrollmentStatus) && $enrollmentStatus === 'approved')
                <div><strong>Total Materi:</strong> {{ $course->materials->count() }} Bab</div>
                <div><strong>Total Tugas:</strong> {{ $course->assignments->count() }} Tugas</div>
            @endif
        </div>
    </div>
</div>

{{-- JIKA MAHASISWA BELUM APPROVED: HANYA TAMPILKAN STATUS PENDAFTARAN --}}
@if(Auth::user()->isMahasiswa() && isset($enrollmentStatus) && $enrollmentStatus !== 'approved')
    <div class="card" style="padding: 2.5rem 1.75rem; text-align: center;">
        @if($enrollmentStatus === 'pending')
            <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900); margin-bottom: 0.5rem;">
                Pendaftaran Anda Sedang Menunggu Persetujuan Dosen
            </h2>
            <p style="font-size: 0.9375rem; color: var(--slate-600); max-width: 600px; margin: 0 auto 1.5rem auto; line-height: 1.6;">
                Permohonan pendaftaran Anda pada mata kuliah <strong>{{ $course->nama_mk }}</strong> telah terkirim kepada Dosen pengampu <strong>{{ $course->dosen->name ?? 'Dosen' }}</strong>.
            </p>
        @elseif($enrollmentStatus === 'rejected')
            <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900); margin-bottom: 0.5rem;">
                Permohonan Pendaftaran Anda Ditolak
            </h2>
            @if(\Illuminate\Support\Facades\Route::has('courses.enroll-request'))
                <form action="{{ route('courses.enroll-request', $course->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Ajukan Permohonan Pendaftaran Ulang
                    </button>
                </form>
            @endif
        @else
            <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900); margin-bottom: 0.5rem;">
                Anda Belum Terdaftar pada Mata Kuliah Ini
            </h2>
            @if(\Illuminate\Support\Facades\Route::has('courses.enroll-request'))
                <form action="{{ route('courses.enroll-request', $course->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; font-size: 0.9375rem;">
                        + Ajukan Pendaftaran ke Kelas Ini
                    </button>
                </form>
            @endif
        @endif
    </div>

{{-- JIKA DOSEN ATAU MAHASISWA APPROVED: TAMPILKAN TABS LENGKAP --}}
@else
    @php
        $initialTab = request('tab', 'tab-materials');
        if ($initialTab === 'materials') $initialTab = 'tab-materials';
        if ($initialTab === 'assignments') $initialTab = 'tab-assignments';
        if ($initialTab === 'students') $initialTab = 'tab-students';
    @endphp

    <!-- Tabs Navigation -->
    <div style="display: flex; gap: 0.5rem; border-bottom: 2px solid var(--slate-200); margin-bottom: 1.5rem; flex-wrap: wrap;" id="courseTabs">
        <button type="button" class="tab-btn {{ $initialTab === 'tab-materials' ? 'active' : '' }}" onclick="switchTab('tab-materials', this)">
            Materi Pembelajaran ({{ $course->materials->count() }})
        </button>
        <button type="button" class="tab-btn {{ $initialTab === 'tab-assignments' ? 'active' : '' }}" onclick="switchTab('tab-assignments', this)">
            Tugas &amp; Evaluasi ({{ $course->assignments->count() }})
        </button>
        @if(Auth::user()->isDosen())
        <button type="button" class="tab-btn {{ $initialTab === 'tab-students' ? 'active' : '' }}" onclick="switchTab('tab-students', this)">
            Persetujuan Mahasiswa 
            @if($course->pendingStudents->count() > 0)
                <span style="background-color: var(--tel-red); color: #ffffff; padding: 0.125rem 0.4375rem; border-radius: 9999px; font-size: 0.6875rem; margin-left: 0.25rem;">
                    {{ $course->pendingStudents->count() }}
                </span>
            @else
                ({{ $course->approvedStudents->count() }})
            @endif
        </button>
        @endif
    </div>

    <style>
        .tab-btn {
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            padding: 0.75rem 1.25rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--slate-600);
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .tab-btn:hover {
            color: var(--tel-red);
        }
        .tab-btn.active {
            color: var(--tel-red);
            border-bottom-color: var(--tel-red);
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>

    <!-- TAB 1: MATERI PEMBELAJARAN -->
    <div id="tab-materials" class="tab-content {{ $initialTab === 'tab-materials' ? 'active' : '' }}">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h2 style="font-size: 1.1875rem; font-weight: 700; color: var(--slate-900);">Bahan Ajar &amp; Materi Perkuliahan</h2>
                <p style="font-size: 0.8125rem; color: var(--slate-500);">Pelajari materi ajar yang disusun terstruktur per minggu perkuliahan.</p>
            </div>

            @if(Auth::user()->isDosen() && \Illuminate\Support\Facades\Route::has('materials.create'))
                <a href="{{ route('materials.create', $course->id) }}" class="btn btn-primary btn-sm">
                    + Tambah Materi Baru
                </a>
            @endif
        </div>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($course->materials as $material)
                <div class="card" style="margin-bottom: 0;">
                    <div class="card-header" style="background-color: var(--slate-50); padding: 1rem 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 0.625rem;">
                            <span style="font-size: 0.8125rem; font-weight: 500; color: var(--slate-500);">Minggu ke-{{ $material->minggu_ke }} &bull;</span>
                            <h3 style="font-size: 1rem; font-weight: 700; color: var(--slate-900); margin: 0;">
                                {{ $material->judul }}
                            </h3>
                        </div>

                        @if(Auth::user()->isDosen())
                            <div style="display: flex; gap: 0.375rem;">
                                @if(\Illuminate\Support\Facades\Route::has('materials.edit'))
                                    <a href="{{ route('materials.edit', $material->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                @endif
                                @if(\Illuminate\Support\Facades\Route::has('materials.destroy'))
                                    <form action="{{ route('materials.destroy', $material->id) }}" method="POST" onsubmit="return confirm('Hapus materi ini?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="card-body" style="padding: 1.25rem;">
                        <div style="font-size: 0.9375rem; color: var(--slate-700); line-height: 1.6; white-space: pre-line;">
                            {{ $material->konten }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="card" style="padding: 2.5rem; text-align: center; color: var(--slate-500);">
                    Belum ada materi diterbitkan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 2: TUGAS & EVALUASI -->
    <div id="tab-assignments" class="tab-content {{ $initialTab === 'tab-assignments' ? 'active' : '' }}">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h2 style="font-size: 1.1875rem; font-weight: 700; color: var(--slate-900);">Tugas &amp; Evaluasi Pembelajaran</h2>
                <p style="font-size: 0.8125rem; color: var(--slate-500);">Kumpulkan tugas terstruktur sebelum batas waktu (deadline) berakhir.</p>
            </div>

            @if(Auth::user()->isDosen() && \Illuminate\Support\Facades\Route::has('assignments.create'))
                <a href="{{ route('assignments.create', $course->id) }}" class="btn btn-primary btn-sm">
                    + Buat Tugas Baru
                </a>
            @endif
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            @forelse($course->assignments as $assignment)
                @php
                    $isOverdue = method_exists($assignment, 'isOverdue')
                        ? $assignment->isOverdue()
                        : ($assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->isPast() : false);
                    $submission = Auth::user()->isMahasiswa() ? $assignment->submissions->first() : null;
                @endphp
                <div class="card" style="margin-bottom: 0;">
                    <div class="card-header" style="background-color: var(--slate-50); padding: 1rem 1.25rem;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem; flex-wrap: wrap;">
                                <span style="color: {{ $isOverdue ? '#dc2626' : '#059669' }}; font-weight: 600; font-size: 0.8125rem;">
                                    {{ $isOverdue ? 'Tenggat Berakhir' : 'Aktif' }}
                                </span>
                                <span style="font-size: 0.8125rem; font-weight: 600; color: var(--slate-600);">
                                    Batas Pengumpulan: <strong>{{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->translatedFormat('l, d F Y, H:i') : '-' }} WIB</strong>
                                </span>
                            </div>
                            <h3 style="font-size: 1.0625rem; font-weight: 700; color: var(--slate-900);">
                                {{ $assignment->judul }}
                            </h3>
                        </div>

                        @if(Auth::user()->isDosen() && \Illuminate\Support\Facades\Route::has('assignments.submissions'))
                            <div style="display: flex; gap: 0.375rem; flex-wrap: wrap;">
                                <a href="{{ route('assignments.submissions', $assignment->id) }}" class="btn btn-primary btn-sm">
                                    Lihat Pengumpulan &amp; Nilai ({{ $assignment->submissions->count() }})
                                </a>
                                @if(\Illuminate\Support\Facades\Route::has('assignments.edit'))
                                    <a href="{{ route('assignments.edit', $assignment->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                @endif
                                @if(\Illuminate\Support\Facades\Route::has('assignments.destroy'))
                                    <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="card-body" style="padding: 1.25rem;">
                        <div style="font-size: 0.875rem; color: var(--slate-700); line-height: 1.6; white-space: pre-line; margin-bottom: 1.25rem;">
                            {{ $assignment->deskripsi }}
                        </div>

                        @if(Auth::user()->isMahasiswa())
                            <div style="background-color: var(--slate-50); border: 1px solid var(--slate-200); border-radius: var(--radius-md); padding: 1.25rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.75rem;">
                                    <h4 style="font-size: 0.875rem; font-weight: 700; color: var(--slate-900);">
                                        Status Pengumpulan Jawaban Anda
                                    </h4>
                                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                        @if($submission)
                                            @if($submission->nilai !== null)
                                                <span style="background-color: {{ $submission->nilai >= 60 ? '#d1fae5' : '#fef3c7' }}; color: {{ $submission->nilai >= 60 ? '#065f46' : '#92400e' }}; font-size: 0.75rem; padding: 0.25rem 0.625rem; border-radius: 9999px; font-weight: 700;">
                                                    Nilai: {{ $submission->nilai }}/100 ({{ $submission->status_kelulusan }})
                                                </span>
                                            @else
                                                <span style="background-color: #e2e8f0; color: #475569; font-size: 0.75rem; padding: 0.25rem 0.625rem; border-radius: 9999px; font-weight: 600;">
                                                    Belum Dinilai
                                                </span>
                                            @endif
                                        @else
                                            <span style="color: #d97706; font-weight: 600; font-size: 0.8125rem;">
                                                Belum Dikumpulkan
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if($submission && $submission->nilai !== null && $submission->catatan_dosen)
                                    <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; background-color: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 4px; font-size: 0.85rem; color: #1e3a8a;">
                                        <strong>Catatan Dosen:</strong> {{ $submission->catatan_dosen }}
                                    </div>
                                @endif

                                @if(!$isOverdue && \Illuminate\Support\Facades\Route::has('submissions.store'))
                                    <form action="{{ route('submissions.store', $assignment->id) }}" method="POST">
                                        @csrf
                                        <div class="form-group" style="margin-bottom: 0.75rem;">
                                            <label for="jawaban_{{ $assignment->id }}" class="form-label">
                                                Ketikkan Jawaban Teks Tugas <span class="required-indicator">*</span>
                                            </label>
                                            <textarea 
                                                name="jawaban" 
                                                id="jawaban_{{ $assignment->id }}" 
                                                rows="4" 
                                                class="form-control" 
                                                placeholder="Tuliskan jawaban Anda di sini..." 
                                                required
                                            >{{ old('jawaban', $submission->jawaban ?? '') }}</textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            {{ $submission ? 'Perbarui Jawaban Tugas' : 'Kirim Jawaban Tugas' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card" style="padding: 2.5rem; text-align: center; color: var(--slate-500);">
                    Belum ada penugasan.
                </div>
            @endforelse
        </div>
    </div>

    {{-- TAB 3: PERSETUJUAN & MANAJEMEN MAHASISWA (DOSEN ONLY) --}}
    @if(Auth::user()->isDosen())
    <div id="tab-students" class="tab-content {{ $initialTab === 'tab-students' ? 'active' : '' }}">
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header" style="background-color: var(--slate-50);">
                <h3 style="font-size: 1rem; font-weight: 700; color: var(--slate-900); margin: 0;">
                    Permohonan Pendaftaran Menunggu Persetujuan ({{ $course->pendingStudents->count() }})
                </h3>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th style="text-align: right;">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($course->pendingStudents as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code class="code-pill">{{ $student->nomor_induk ?: '-' }}</code></td>
                                <td style="font-weight: 600; color: var(--slate-900);">{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 0.375rem;">
                                        @if(\Illuminate\Support\Facades\Route::has('courses.enrollments.approve'))
                                            <form action="{{ route('courses.enrollments.approve', ['course' => $course->id, 'user' => $student->id]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-primary btn-sm" style="background-color: #059669; border-color: #059669;">
                                                    ✓ Terima
                                                </button>
                                            </form>
                                        @endif
                                        @if(\Illuminate\Support\Facades\Route::has('courses.enrollments.reject'))
                                            <form action="{{ route('courses.enrollments.reject', ['course' => $course->id, 'user' => $student->id]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    ✕ Tolak
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 1.5rem; color: var(--slate-500);">
                                    Tidak ada antrean permohonan mahasiswa saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <div class="card-header" style="background-color: var(--slate-50);">
                <h3 style="font-size: 1rem; font-weight: 700; color: var(--slate-900); margin: 0;">
                    Mahasiswa Terdaftar Resmi ({{ $course->approvedStudents->count() }})
                </h3>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($course->approvedStudents as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code class="code-pill">{{ $student->nomor_induk ?: '-' }}</code></td>
                                <td style="font-weight: 600; color: var(--slate-900);">{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td style="text-align: right;">
                                    @if(\Illuminate\Support\Facades\Route::has('courses.unenroll'))
                                        <form action="{{ route('courses.unenroll', ['course' => $course->id, 'user' => $student->id]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Keluarkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 2rem; color: var(--slate-500);">
                                    Belum ada mahasiswa yang disetujui pada mata kuliah ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
@endif

@push('scripts')
<script>
    function switchTab(tabId, buttonElement) {
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        const target = document.getElementById(tabId);
        if (target) {
            target.classList.add('active');
            buttonElement.classList.add('active');
        }
    }
</script>
@endpush
@endsection