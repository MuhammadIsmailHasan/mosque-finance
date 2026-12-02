<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const ACTIONS = [
        'auth.login' => 'Login',
        'auth.logout' => 'Logout',
        'auth.failed' => 'Login gagal',
        'auth.password_changed' => 'Ganti password',
        'transaction.created' => 'Tambah transaksi',
        'transaction.updated' => 'Ubah transaksi',
        'transaction.deleted' => 'Hapus transaksi',
        'category.created' => 'Tambah kategori',
        'category.updated' => 'Ubah kategori',
        'category.deleted' => 'Hapus kategori',
        'period.locked' => 'Kunci periode',
        'period.unlocked' => 'Buka kunci periode',
        'settings.updated' => 'Ubah pengaturan',
        'report.pdf' => 'Cetak laporan PDF',
        'report.excel' => 'Unduh laporan Excel',
    ];

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'action', 'auditable_type', 'auditable_id',
        'old_values', 'new_values', 'ip',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function label(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }
}
