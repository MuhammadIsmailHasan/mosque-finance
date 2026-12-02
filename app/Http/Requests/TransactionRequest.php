<?php

namespace App\Http\Requests;

use App\Services\Ledger;
use App\Services\PeriodLock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'amount' => preg_replace('/\D/', '', (string) $this->input('amount')),
            'remove_proof' => $this->boolean('remove_proof'),
        ]);
    }

    public function rules(): array
    {
        $opening = app(Ledger::class)->openingDate()->toDateString();

        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$opening, 'before_or_equal:today'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', $this->input('type'))],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'description' => ['required', 'string', 'max:255'],
            'donor_name' => ['nullable', 'string', 'max:150'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
            'remove_proof' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $date = $this->input('date');

                if ($date && ! $validator->errors()->has('date') && app(PeriodLock::class)->isLocked($date)) {
                    $validator->errors()->add('date', 'Periode '.tanggal($date, 'F Y').' sudah dikunci.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'date' => 'tanggal',
            'type' => 'jenis',
            'category_id' => 'kategori',
            'amount' => 'nominal',
            'description' => 'keterangan',
            'donor_name' => 'nama donatur',
            'proof' => 'bukti',
        ];
    }

    public function messages(): array
    {
        return [
            'date.after_or_equal' => 'Tanggal tidak boleh sebelum tanggal saldo awal.',
            'date.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            'category_id.exists' => 'Kategori tidak sesuai dengan jenis transaksi.',
            'proof.mimes' => 'Bukti harus berupa gambar (JPG, PNG, WebP) atau PDF.',
            'proof.max' => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}
