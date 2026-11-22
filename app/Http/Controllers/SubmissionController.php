<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function grade(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan_dosen' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'nilai' => $validated['nilai'],
            'catatan_dosen' => $validated['catatan_dosen'] ?? null,
        ]);

        return back()->with('success', 'Nilai dan catatan dosen berhasil disimpan.');
    }

    public function exportCsv($assignmentId): StreamedResponse
    {
        $fileName = "rekap_nilai_tugas_{$assignmentId}.csv";

        $rows = Schema::hasTable('submissions')
            ? DB::table('submissions')
                ->leftJoin('users', 'submissions.user_id', '=', 'users.id')
                ->where('submissions.assignment_id', $assignmentId)
                ->select(
                    'submissions.id',
                    'users.name as nama_mahasiswa',
                    'users.email as email_mahasiswa',
                    'submissions.nilai',
                    'submissions.catatan_dosen',
                    'submissions.updated_at'
                )
                ->get()
            : collect();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Nama Mahasiswa', 'Email', 'Nilai', 'Status', 'Catatan Dosen', 'Waktu']);

            foreach ($rows as $index => $row) {
                $status = is_null($row->nilai)
                    ? 'Belum Dinilai'
                    : ($row->nilai >= 60 ? 'Lulus' : 'Tidak Lulus');

                fputcsv($handle, [
                    $index + 1,
                    $row->nama_mahasiswa ?? '-',
                    $row->email_mahasiswa ?? '-',
                    $row->nilai ?? '-',
                    $status,
                    $row->catatan_dosen ?? '-',
                    $row->updated_at ?? '-',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}