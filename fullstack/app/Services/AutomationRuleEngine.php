<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\AutomationRule;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AutomationRuleEngine
{
    public function __construct(
        protected InternalNotificationService $notificationService,
        protected OutgoingWebhookService $webhookService
    ) {}

    /**
     * Memicu evaluasi aturan otomatisasi berdasarkan event & konteks data.
     *
     * @param string $event Contoh: 'lead_baru', 'skor_panas', 'pesanan_lunas'
     * @param array $context Konteks payload (e.g. ['lead' => $lead, 'order' => $order, 'skor' => 85, 'merek_id' => 1])
     * @return array Hasil eksekusi aturan
     */
    public function trigger(string $event, array $context): array
    {
        $merekId = $context['merek_id'] ?? ($context['lead']->merek_id ?? null);

        $rulesQuery = AutomationRule::query()
            ->where('apakah_aktif', true)
            ->where('pemicu', $event);

        if ($merekId !== null) {
            $rulesQuery->where(function ($q) use ($merekId) {
                $q->where('merek_id', $merekId)
                  ->orWhereNull('merek_id');
            });
        }

        $rules = $rulesQuery->get();
        $executed = [];

        foreach ($rules as $rule) {
            if ($this->evaluateConditions($rule->kondisi, $context)) {
                $results = $this->executeActions($rule->aksi, $context, $rule);
                $rule->increment('jumlah_dieksekusi');
                $rule->update(['dieksekusi_terakhir_pada' => now()]);

                $executed[] = [
                    'rule_id' => $rule->id,
                    'rule_nama' => $rule->nama,
                    'actions_executed' => $results,
                ];

                AuditLog::record(
                    action: 'eksekusi_aturan_otomasi',
                    auditable: $rule,
                    description: "Aturan otomatisasi [{$rule->nama}] berhasil dieksekusi untuk event '{$event}'."
                );
            }
        }

        return $executed;
    }

    /**
     * Evaluasi kondisi rule.
     */
    public function evaluateConditions(?array $conditions, array $context): bool
    {
        if (empty($conditions)) {
            return true;
        }

        foreach ($conditions as $cond) {
            $field = $cond['field'] ?? null;
            $operator = $cond['operator'] ?? '=';
            $expected = $cond['nilai'] ?? null;

            $actual = $this->extractFieldValue($field, $context);

            if (!$this->compare($actual, $operator, $expected)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Ekstraksi nilai field dari context bersarang.
     */
    protected function extractFieldValue(?string $field, array $context): mixed
    {
        if (!$field) {
            return null;
        }

        if (array_key_exists($field, $context)) {
            return $context[$field];
        }

        // Cek jika field bersarang seperti lead.status, lead.skor, order.total_harga
        $parts = explode('.', $field);
        $curr = $context;
        foreach ($parts as $part) {
            if (is_array($curr) && array_key_exists($part, $curr)) {
                $curr = $curr[$part];
            } elseif (is_object($curr) && isset($curr->{$part})) {
                $curr = $curr->{$part};
            } else {
                return null;
            }
        }

        return $curr;
    }

    /**
     * Pembanding logika operator.
     */
    protected function compare(mixed $actual, string $operator, mixed $expected): bool
    {
        return match ($operator) {
            '=', '==', 'sama_dengan' => $actual == $expected,
            '!=', '<>', 'tidak_sama_dengan' => $actual != $expected,
            '>', 'lebih_dari' => (float)$actual > (float)$expected,
            '>=' => (float)$actual >= (float)$expected,
            '<', 'kurang_dari' => (float)$actual < (float)$expected,
            '<=' => (float)$actual <= (float)$expected,
            'contains', 'mengandung' => is_string($actual) && str_contains(strtolower($actual), strtolower((string)$expected)),
            'in' => in_array($actual, (array)$expected),
            default => false,
        };
    }

    /**
     * Jalankan daftar aksi.
     */
    protected function executeActions(?array $actions, array $context, AutomationRule $rule): array
    {
        if (empty($actions)) {
            return [];
        }

        $results = [];

        foreach ($actions as $action) {
            $type = $action['tipe'] ?? null;

            try {
                switch ($type) {
                    case 'tugaskan_cs':
                        $results[] = $this->actionAssignCs($action, $context);
                        break;

                    case 'notifikasi_internal':
                        $results[] = $this->actionNotifyInternal($action, $context, $rule);
                        break;

                    case 'ubah_status_lead':
                        $results[] = $this->actionUpdateLeadStatus($action, $context);
                        break;

                    case 'webhook_keluar':
                        $results[] = $this->actionDispatchWebhook($action, $context);
                        break;

                    default:
                        Log::info("Aksi otomatisasi tidak dikenali: {$type}");
                        $results[] = ['tipe' => $type, 'status' => 'skipped'];
                        break;
                }
            } catch (\Throwable $e) {
                Log::error("Gagal menjalankan aksi otomatisasi {$type}: " . $e->getMessage());
                $results[] = ['tipe' => $type, 'status' => 'failed', 'error' => $e->getMessage()];
            }
        }

        return $results;
    }

    protected function actionAssignCs(array $action, array $context): array
    {
        $lead = $context['lead'] ?? null;
        if (!$lead instanceof Lead && is_numeric($lead)) {
            $lead = Lead::find($lead);
        }

        if (!$lead) {
            return ['tipe' => 'tugaskan_cs', 'status' => 'skipped', 'reason' => 'Lead tidak ditemukan'];
        }

        $assigneeId = $action['staf_id'] ?? null;
        if (!$assigneeId) {
            // Pilih staf CS/Sales yang aktif secara bergantian
            $csUser = User::where('is_active', true)
                ->where('role', \App\Enums\Role::STAF_CS_SALES->value)
                ->inRandomOrder()
                ->first();
            $assigneeId = $csUser?->id;
        }

        if ($assigneeId) {
            $lead->update(['ditugaskan_ke_id' => $assigneeId]);
            return ['tipe' => 'tugaskan_cs', 'status' => 'success', 'assigned_to' => $assigneeId];
        }

        return ['tipe' => 'tugaskan_cs', 'status' => 'no_cs_available'];
    }

    protected function actionNotifyInternal(array $action, array $context, AutomationRule $rule): array
    {
        $judul = $action['judul'] ?? "Otomatisasi: {$rule->nama}";
        $pesan = $action['pesan'] ?? "Aturan [{$rule->nama}] telah berhasil dipicu.";
        $link = $action['link'] ?? '/';

        $users = User::where('is_active', true)
            ->whereIn('role', [\App\Enums\Role::MANAJER_PEMASARAN->value, \App\Enums\Role::SUPER_ADMIN->value])
            ->get();
        foreach ($users as $user) {
            $user->notify(new \App\Notifications\InternalAlertNotification($judul, $pesan, $link, 'info'));
        }

        return ['tipe' => 'notifikasi_internal', 'status' => 'success', 'notified_users' => $users->count()];
    }

    protected function actionUpdateLeadStatus(array $action, array $context): array
    {
        $lead = $context['lead'] ?? null;
        if (!$lead instanceof Lead && is_numeric($lead)) {
            $lead = Lead::find($lead);
        }

        if (!$lead) {
            return ['tipe' => 'ubah_status_lead', 'status' => 'skipped'];
        }

        $newStatus = $action['status'] ?? 'prospek';
        $lead->update(['status' => $newStatus]);

        return ['tipe' => 'ubah_status_lead', 'status' => 'success', 'new_status' => $newStatus];
    }

    protected function actionDispatchWebhook(array $action, array $context): array
    {
        $event = $action['event'] ?? 'automation.triggered';
        $payload = $action['payload'] ?? $context;

        $results = $this->webhookService->dispatch($event, $payload, $context['merek_id'] ?? null);

        return ['tipe' => 'webhook_keluar', 'status' => 'success', 'results' => $results];
    }
}
