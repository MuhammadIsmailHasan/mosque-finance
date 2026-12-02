<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    public const TYPES = [
        'income' => 'Pemasukan',
        'expense' => 'Pengeluaran',
    ];

    protected $fillable = [
        'date', 'type', 'category_id', 'amount', 'description',
        'donor_name', 'proof_path', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isIncome(): bool
    {
        return $this->type === 'income';
    }
}
