@extends('layouts.app')

@section('title', 'Katalog Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Daftar Mata Kuliah</h2>
            <p class="card-subtitle">Menampilkan hasil pencarian, filter semester, dan pengurutan data mata kuliah.</p>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('courses.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.75rem; margin-bottom: 1.5rem; align-items: end;">
            <div>
                <label for="search" class="form-label">Pencarian</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    class="form-control"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari berdasarkan kode atau nama MK..."
                >
            </div>

            <div>
                <label for="semester" class="form-label">Filter Semester</label>
                <select id="semester" name="semester" class="form-control">
                    <option value="">Semua Semester</option>
                    @foreach(($semesters ?? collect()) as $sem)
                        <option value="{{ $sem }}" {{ ($semester ?? '') == $sem ? 'selected' : '' }}>
                            {{ $sem }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sort" class="form-label">Urutkan</label>
                <select id="sort" name="sort" class="form-control">
                    <option value="nama_asc" {{ ($sort ?? 'nama_asc') === 'nama_asc' ? 'selected' : '' }}>Nama (A - Z)</option>
                    <option value="nama_desc" {{ ($sort ?? '') === 'nama_desc' ? 'selected' : '' }}>Nama (Z - A)</option>
                    <option value="sks_asc" {{ ($sort ?? '') === 'sks_asc' ? 'selected' : '' }}>SKS (Terendah)</option>
                    <option value="sks_desc" {{ ($sort ?? '') === 'sks_desc' ? 'selected' : '' }}>SKS (Tertinggi)</option>
                </select>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filter &amp; Cari</button>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        @if(($courses ?? collect())->isEmpty())
            <div style="text-align: center; padding: 2.5rem 1rem; color: var(--slate-500);">
                Belum ada data mata kuliah yang tersedia.
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem;">
                @foreach($courses as $course)
                    @php
                        $kodeMk = $course->kode_mk ?? $course->kode ?? '-';
                        $namaMk = $course->nama_mk ?? $course->nama ?? 'Mata Kuliah';
                        $sksMk = $course->sks ?? null;
                        $semMk = $course->semester ?? null;
                        $descMk = $course->deskripsi ?? $course->description ?? null;
                        $detailUrl = (!empty($course->id) && \Illuminate\Support\Facades\Route::has('courses.show'))
                            ? route('courses.show', $course->id)
                            : null;
                    @endphp

                    @if($detailUrl)
                        <a href="{{ $detailUrl }}" style="text-decoration: none; color: inherit; display: block;">
                            <div class="card" style="margin-bottom: 0; height: 100%; cursor: pointer;">
                                <div class="card-body">
                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                        <span class="code-pill">{{ $kodeMk }}</span>
                                        @if(!is_null($sksMk))
                                            <span class="badge">{{ $sksMk }} SKS</span>
                                        @endif
                                    </div>

                                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--slate-900); margin-bottom: 0.375rem;">
                                        {{ $namaMk }}
                                    </h3>

                                    @if($descMk)
                                        <p style="font-size: 0.8125rem; color: var(--slate-600); margin-bottom: 0.75rem;">
                                            {{ \Illuminate\Support\Str::limit($descMk, 110) }}
                                        </p>
                                    @endif

                                    @if($semMk)
                                        <div class="badge badge-slate">Semester: {{ $semMk }}</div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="card" style="margin-bottom: 0; height: 100%;">
                            <div class="card-body">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                    <span class="code-pill">{{ $kodeMk }}</span>
                                    @if(!is_null($sksMk))
                                        <span class="badge">{{ $sksMk }} SKS</span>
                                    @endif
                                </div>

                                <h3 style="font-size: 1rem; font-weight: 700; color: var(--slate-900); margin-bottom: 0.375rem;">
                                    {{ $namaMk }}
                                </h3>

                                @if($descMk)
                                    <p style="font-size: 0.8125rem; color: var(--slate-600); margin-bottom: 0.75rem;">
                                        {{ \Illuminate\Support\Str::limit($descMk, 110) }}
                                    </p>
                                @endif

                                @if($semMk)
                                    <div class="badge badge-slate">Semester: {{ $semMk }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection