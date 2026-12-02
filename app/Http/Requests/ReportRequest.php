<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'jenis' => ['nullable', Rule::in(['income', 'expense'])],
            'tanggal_laporan' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public function attributes(): array
    {
        return [
            'dari' => 'tanggal awal',
            'sampai' => 'tanggal akhir',
            'jenis' => 'jenis',
            'tanggal_laporan' => 'tanggal laporan',
        ];
    }

    public function from(): Carbon
    {
        return Carbon::parse($this->validated('dari'));
    }

    public function to(): Carbon
    {
        return Carbon::parse($this->validated('sampai'));
    }

    public function type(): ?string
    {
        return $this->validated('jenis');
    }

    public function reportDate(): Carbon
    {
        return Carbon::parse($this->validated('tanggal_laporan') ?? today());
    }
}
