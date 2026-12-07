<?php

namespace App\Http\Requests\Admin;

use App\Models\ConsoleType;
use App\Models\RatePlan;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'console_type_id' => ['required', Rule::exists(ConsoleType::class, 'id')],
            'name' => ['required', 'string', 'max:60'],
            'billing_mode' => ['required', Rule::in(array_keys(RatePlan::modes()))],
            'duration_minutes' => ['required', 'integer', 'min:30', 'max:600', 'multiple_of:15'],
            'price' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'console_type_id.required' => __('Pilih tipe konsol dulu.'),
            'console_type_id.exists' => __('Tipe konsol tidak ditemukan.'),
            'name.required' => __('Beri nama paket, mis. Paket Mabar 3 Jam.'),
            'billing_mode.in' => __('Jenis tarif tidak dikenal.'),
            'duration_minutes.integer' => __('Durasi harus berupa angka menit.'),
            'duration_minutes.min' => __('Durasi minimal 30 menit.'),
            'duration_minutes.max' => __('Durasi maksimal 600 menit (10 jam).'),
            'duration_minutes.multiple_of' => __('Durasi harus kelipatan 15 menit.'),
            'price.required' => __('Harga belum diisi.'),
            'price.integer' => __('Harga harus berupa angka.'),
            'price.min' => __('Harga minimal Rp 1.000.'),
            'price.max' => __('Harga maksimal Rp 10.000.000.'),
            'description.max' => __('Deskripsi maksimal 255 karakter.'),
        ];
    }

    /**
     * Admin boleh mengetik "28.000" atau "28 000" di kolom harga. Pemisah
     * ribuan dibuang di sini supaya angka yang tersimpan tetap murni.
     */
    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->filled('price')) {
            $digits = preg_replace('/\D/', '', (string) $this->input('price'));

            $merge['price'] = $digits === '' ? null : (int) $digits;
        }

        if ($this->filled('name')) {
            $merge['name'] = trim((string) $this->input('name'));
        }

        if ($this->filled('duration_minutes')) {
            $merge['duration_minutes'] = (int) $this->input('duration_minutes');
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    /**
     * Satu tipe konsol hanya boleh punya satu plan per durasi. Aturan ini
     * diperkuat unique constraint di tabel rate_plans, tapi dicek lebih dulu
     * supaya admin mendapat pesan yang jelas.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $duplicate = RatePlan::query()
                ->where('console_type_id', $this->input('console_type_id'))
                ->where('duration_minutes', $this->input('duration_minutes'))
                ->when($this->route('ratePlan'), fn ($query, $plan) => $query->whereKeyNot($plan->id))
                ->exists();

            if ($duplicate) {
                $validator->errors()->add(
                    'duration_minutes',
                    __('Tipe konsol ini sudah punya tarif untuk durasi tersebut. Ubah durasinya atau edit tarif yang sudah ada.'),
                );
            }
        });
    }
}