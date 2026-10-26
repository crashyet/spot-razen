<?php

namespace App\Http\Controllers\SuperAdmin\AuditLog;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /** Menampilkan daftar riwayat log aktivitas audit. */
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->latest('created_at');

        if ($request->filled('action')) {
            $query->where('tindakan', $request->input('action'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('deskripsi', 'like', "%{$search}%")
                  ->orWhere('nama_pengguna', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString();
        $actions = AuditLog::select('tindakan')->distinct()->get()->map(function ($log) {
            return [
                'value' => $log->tindakan,
                'label' => $log->actionLabel(),
            ];
        });

        return view('super_admin.audit_log.index', compact('logs', 'actions'));
    }
}
