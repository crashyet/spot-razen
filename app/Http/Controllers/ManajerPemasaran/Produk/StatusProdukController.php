<?php

namespace App\Http\Controllers\ManajerPemasaran\Produk;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StatusProdukController extends Controller
{
    /** Memperbarui status siklus hidup produk dengan validasi kelengkapan atribut. */
    public function toggleStatus(Request $request, Product $produk): RedirectResponse
    {
        $this->authorize('update', $produk);

        $targetStatus = $request->input('target_status');
        if (! in_array($targetStatus, ['draft', 'active', 'paused', 'archived'], true)) {
            return back()->withErrors(['status' => 'Transisi status tidak valid.']);
        }

        if ($targetStatus === 'active') {
            $missing = $produk->missingRequiredFields();
            if (! empty($missing)) {
                return back()->withErrors([
                    'status' => 'Produk tidak dapat diaktifkan karena ada atribut wajib yang belum diisi: ' . implode(', ', $missing) . '.',
                ]);
            }
        }

        $oldStatus = $produk->status;
        $produk->update(['status' => $targetStatus]);

        AuditLog::record(
            action: 'transition_product_status',
            auditable: $produk,
            description: "Mengubah status produk '{$produk->name}' dari {$oldStatus} menjadi {$targetStatus}",
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => $targetStatus]
        );

        return back()->with('status', 'Status produk berhasil diubah menjadi ' . ucfirst($targetStatus) . '.');
    }
}
