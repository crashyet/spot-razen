<?php

namespace App\Http\Controllers\SuperAdmin\Pencadangan;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PencadanganController extends Controller
{
    /** Menampilkan halaman pengelolaan pencadangan basis data (AK-06). */
    public function index(): View
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $files = collect(File::files($backupDir))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql.gz'))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->values()
            ->map(function ($f) {
                return [
                    'nama_berkas' => $f->getFilename(),
                    'ukuran_kb' => round($f->getSize() / 1024, 2),
                    'dibuat_pada' => \Carbon\Carbon::createFromTimestamp($f->getMTime())->translatedFormat('d F Y, H:i:s') . ' WIB',
                    'timestamp' => $f->getMTime(),
                ];
            });

        return view('super_admin.pencadangan.index', compact('files'));
    }

    /** Memicu pembuatan berkas cadangan basis data baru secara instan. */
    public function store(): RedirectResponse
    {
        Artisan::call('backup:database');

        return back()->with('status', 'Pencadangan basis data baru berhasil dibuat dan disimpan.');
    }

    /** Mengunduh berkas cadangan data .sql.gz. */
    public function download(string $filename): BinaryFileResponse
    {
        $filepath = storage_path("app/backups/{$filename}");
        if (!File::exists($filepath)) {
            abort(404, 'Berkas cadangan tidak ditemukan.');
        }

        return response()->download($filepath);
    }

    /** Memulihkan data dari berkas cadangan yang dipilih. */
    public function restore(Request $request, string $filename): RedirectResponse
    {
        $exitCode = Artisan::call('backup:restore', [
            '--file' => $filename,
        ]);

        if ($exitCode === 0) {
            return back()->with('status', "Basis data berhasil dipulihkan dari berkas: {$filename}");
        }

        return back()->withErrors(['restore' => 'Gagal melakukan pemulihan basis data. Periksa log sistem.']);
    }
}
