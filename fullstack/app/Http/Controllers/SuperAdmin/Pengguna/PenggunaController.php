<?php

namespace App\Http\Controllers\SuperAdmin\Pengguna;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreUserRequest;
use App\Http\Requests\SuperAdmin\UpdateUserRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    /** Menampilkan daftar pengguna internal dengan pencarian dan filter. */
    public function index(Request $request): View
    {
        $query = User::with('brands')->latest();

        // Pencarian berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role') && Role::isValid($request->input('role'))) {
            $query->where('role', $request->input('role'));
        }

        // Filter status aktif/nonaktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $users = $query->paginate(12)->withQueryString();
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $roles = Role::cases();
        $brands = Brand::active()->orderBy('nama')->get();

        return view('super_admin.pengguna.index', compact('users', 'totalUsers', 'activeUsers', 'roles', 'brands'));
    }

    /** Menampilkan formulir penambahan pengguna baru (dialihkan ke modal pada indeks). */
    public function create(): RedirectResponse
    {
        return redirect()->route('super_admin.pengguna.index', ['action' => 'create']);
    }

    /** Menyimpan data pengguna baru beserta alokasi brand dan audit log. */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $user = new User();
            $user->name = trim((string) $request->validated('name'));
            $user->email = strtolower(trim((string) $request->validated('email')));
            $user->password = Hash::make($request->validated('password'));
            $user->role = $request->validated('role');
            $user->is_active = $request->boolean('is_active', true);
            $user->save();

            $brandIds = $request->validated('brand_ids', []);
            $user->brands()->sync($brandIds);

            AuditLog::record(
                'create_user',
                $user,
                "Membuat akun pengguna baru: {$user->name} ({$user->email}) dengan role {$user->role}",
                null,
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'brand_ids' => $brandIds,
                ]
            );
        });

        return redirect()->route('super_admin.pengguna.index')
            ->with('status', 'Pengguna baru berhasil ditambahkan ke sistem.');
    }

    /** Menampilkan detail informasi dan riwayat aktivitas pengguna. */
    public function show(User $pengguna): View
    {
        $pengguna->load('brands');
        $roles = Role::cases();
        $brands = Brand::orderBy('nama')->get();
        $auditLogs = AuditLog::where('tipe_entitas', User::class)
            ->where('id_entitas', $pengguna->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('super_admin.pengguna.show', compact('pengguna', 'roles', 'brands', 'auditLogs'));
    }

    /** Menampilkan formulir pengubahan data pengguna (dialihkan ke modal pada indeks). */
    public function edit(User $pengguna): RedirectResponse
    {
        return redirect()->route('super_admin.pengguna.index', ['action' => 'edit', 'edit_id' => $pengguna->id]);
    }

    /** Memperbarui data pengguna, role, status, kata sandi, dan alokasi brand. */
    public function update(UpdateUserRequest $request, User $pengguna): RedirectResponse
    {
        // Proteksi agar Super Admin aktif terakhir tidak dapat dinonaktifkan atau diturunkan rolenya
        if ($pengguna->isLastActiveSuperAdmin()) {
            if ($request->validated('role') !== Role::SUPER_ADMIN->value) {
                return back()->withInput()->withErrors(['role' => 'Tidak dapat mengubah role Super Admin aktif terakhir pada sistem.']);
            }
            if (! $request->boolean('is_active', true)) {
                return back()->withInput()->withErrors(['is_active' => 'Tidak dapat menonaktifkan Super Admin aktif terakhir pada sistem.']);
            }
        }

        DB::transaction(function () use ($request, $pengguna) {
            $pengguna->load('brands');
            $oldValues = [
                'name' => $pengguna->name,
                'email' => $pengguna->email,
                'role' => $pengguna->role,
                'is_active' => $pengguna->is_active,
                'brand_ids' => $pengguna->brands->pluck('id')->all(),
            ];

            $pengguna->name = trim((string) $request->validated('name'));
            $pengguna->email = strtolower(trim((string) $request->validated('email')));
            $pengguna->role = $request->validated('role');
            $pengguna->is_active = $request->boolean('is_active', true);

            if ($request->filled('password')) {
                $pengguna->password = Hash::make($request->validated('password'));
            }

            $pengguna->save();

            $brandIds = $request->validated('brand_ids', []);
            $pengguna->brands()->sync($brandIds);

            $newValues = [
                'name' => $pengguna->name,
                'email' => $pengguna->email,
                'role' => $pengguna->role,
                'is_active' => $pengguna->is_active,
                'brand_ids' => $brandIds,
            ];

            AuditLog::record(
                'update_user',
                $pengguna,
                "Memperbarui akun pengguna: {$pengguna->name} ({$pengguna->email})",
                $oldValues,
                $newValues
            );
        });

        if (url()->previous() === route('super_admin.pengguna.show', $pengguna) || str_contains(url()->previous(), "/super-admin/pengguna/{$pengguna->id}")) {
            return redirect()->route('super_admin.pengguna.show', $pengguna)
                ->with('status', "Data pengguna {$pengguna->name} berhasil diperbarui.");
        }

        return redirect()->route('super_admin.pengguna.index')
            ->with('status', "Data pengguna {$pengguna->name} berhasil diperbarui.");
    }

    /** Mengubah status aktif/nonaktif akun pengguna secara cepat. */
    public function toggleStatus(User $pengguna): RedirectResponse
    {
        if ($pengguna->isLastActiveSuperAdmin() && $pengguna->isActive()) {
            return back()->with('error', 'Tidak dapat menonaktifkan Super Admin aktif terakhir.');
        }

        $oldStatus = $pengguna->is_active;
        $pengguna->is_active = ! $oldStatus;
        $pengguna->save();

        $actionDesc = $pengguna->is_active ? 'mengaktifkan' : 'menonaktifkan';

        AuditLog::record(
            'toggle_user_status',
            $pengguna,
            "Telah {$actionDesc} akun pengguna: {$pengguna->name} ({$pengguna->email})",
            ['is_active' => $oldStatus],
            ['is_active' => $pengguna->is_active]
        );

        return back()->with('status', "Akun {$pengguna->name} berhasil di-{$actionDesc}.");
    }
}
