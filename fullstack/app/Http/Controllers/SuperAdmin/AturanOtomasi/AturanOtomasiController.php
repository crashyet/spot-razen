<?php

namespace App\Http\Controllers\SuperAdmin\AturanOtomasi;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\AutomationRule;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AturanOtomasiController extends Controller
{
    /**
     * Menampilkan daftar aturan alur kerja otomatis (AK-09).
     */
    public function index(): View
    {
        $rules = AutomationRule::with('merek')
            ->latest()
            ->paginate(15);

        $brands = Brand::where('apakah_aktif', true)->orderBy('nama')->get();
        $csUsers = User::where('role', \App\Enums\Role::STAF_CS_SALES->value)->get();

        $triggerOptions = [
            'lead_baru' => 'Lead Baru Dibuat (lead_baru)',
            'skor_panas' => 'Skor Kecocokan Prospek Panas (skor_panas)',
            'pesanan_lunas' => 'Pembayaran Pesanan Lunas (pesanan_lunas)',
        ];

        $actionOptions = [
            'tugaskan_cs' => 'Tugaskan Otomatis ke Staf CS',
            'ubah_status_lead' => 'Ubah Status Prospek',
            'notifikasi_internal' => 'Kirim Notifikasi Internal Tim',
            'webhook_keluar' => 'Picu Webhook Keluar (Integrasi Eksternal)',
        ];

        return view('super_admin.aturan_otomasi.index', compact('rules', 'brands', 'csUsers', 'triggerOptions', 'actionOptions'));
    }

    /**
     * Menyimpan aturan alur kerja baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:255',
            'pemicu' => 'required|string|max:50',
            'merek_id' => 'nullable|exists:merek,id',
            'kondisi_field' => 'nullable|string',
            'kondisi_operator' => 'nullable|string',
            'kondisi_nilai' => 'nullable|string',
            'aksi_tipe' => 'required|string',
            'aksi_param' => 'nullable|string',
        ]);

        $operatorMap = [
            'sama_dengan' => '=',
            'tidak_sama_dengan' => '!=',
            'lebih_dari' => '>',
            'kurang_dari' => '<',
            'mengandung' => 'contains',
        ];

        $conditions = [];
        if (!empty($validated['kondisi_field'])) {
            $rawOp = $validated['kondisi_operator'] ?? '=';
            $conditions[] = [
                'field' => $validated['kondisi_field'],
                'operator' => $operatorMap[$rawOp] ?? $rawOp,
                'nilai' => $validated['kondisi_nilai'] ?? '',
            ];
        }

        $actions = [];
        if ($validated['aksi_tipe'] === 'tugaskan_cs') {
            $actions[] = [
                'tipe' => 'tugaskan_cs',
                'staf_id' => $validated['aksi_param'] ?: null,
            ];
        } elseif ($validated['aksi_tipe'] === 'ubah_status_lead') {
            $actions[] = [
                'tipe' => 'ubah_status_lead',
                'status' => $validated['aksi_param'] ?: 'qualified',
            ];
        } elseif ($validated['aksi_tipe'] === 'webhook_keluar') {
            $actions[] = [
                'tipe' => 'webhook_keluar',
                'event' => $validated['aksi_param'] ?: $validated['pemicu'],
            ];
        } else {
            $actions[] = [
                'tipe' => 'notifikasi_internal',
                'judul' => 'Pemberitahuan Otomatis: ' . $validated['nama'],
                'pesan' => $validated['aksi_param'] ?: 'Aturan alur kerja otomatis dipicu.',
            ];
        }

        $rule = AutomationRule::create([
            'merek_id' => $validated['merek_id'] ?: null,
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'pemicu' => $validated['pemicu'],
            'kondisi' => $conditions,
            'aksi' => $actions,
            'apakah_aktif' => $request->boolean('apakah_aktif'),
        ]);

        AuditLog::record(
            action: 'buat_aturan_otomasi',
            auditable: $rule,
            description: "Aturan alur kerja otomatis [{$rule->nama}] dibuat untuk pemicu {$rule->pemicu}."
        );

        return redirect()->route('super_admin.aturan_otomasi.index')
            ->with('success', 'Aturan alur kerja berhasil dibuat.');
    }

    /**
     * Mengaktifkan atau menonaktifkan aturan.
     */
    public function toggle(AutomationRule $rule): RedirectResponse
    {
        $rule->update([
            'apakah_aktif' => !$rule->apakah_aktif,
        ]);

        $status = $rule->apakah_aktif ? 'diaktifkan' : 'dinonaktifkan';

        AuditLog::record(
            action: 'toggle_aturan_otomasi',
            auditable: $rule,
            description: "Aturan alur kerja [{$rule->nama}] {$status}."
        );

        return back()->with('success', "Aturan alur kerja berhasil {$status}.");
    }

    /**
     * Menghapus aturan alur kerja.
     */
    public function destroy(AutomationRule $rule): RedirectResponse
    {
        $name = $rule->nama;
        $rule->delete();

        AuditLog::record(
            action: 'hapus_aturan_otomasi',
            description: "Aturan alur kerja [{$name}] telah dihapus."
        );

        return back()->with('success', 'Aturan alur kerja berhasil dihapus.');
    }
}
