<?php

namespace App\Http\Requests\Admin;

use App\Models\ConsoleType;
use App\Models\Display;
use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitRequest extends FormRequest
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
        $unitId = $this->route('unit')?->id;

        return [
            'station_code' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9]+(?:-[A-Z0-9]+)*$/',
                Rule::unique('units', 'station_code')->ignore($unitId),
            ],
            'seat_label' => ['nullable', 'string', 'max:60'],
            'console_type_id' => ['required', Rule::exists(ConsoleType::class, 'id')],
            'display_id' => ['nullable', Rule::exists(Display::class, 'id')],
            'status' => ['required', Rule::in([Unit::STATUS_READY, Unit::STATUS_MAINTENANCE])],
            'is_private' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'station_code.regex' => __('Kode unit hanya boleh huruf kapital dan angka, dipisah tanda hubung. Contoh: PS5-01.'),
            'station_code.unique' => __('Kode unit sudah dipakai unit lain.'),
            'console_type_id.required' => __('Pilih tipe konsol dulu.'),
            'console_type_id.exists' => __('Tipe konsol tidak ditemukan.'),
            'display_id.exists' => __('Monitor tidak ditemukan.'),
        ];
    }

    /**
     * Kode unit dinormalisasi ke huruf kapital supaya filter di dashboard
     * dan pencarian admin konsisten.
     *
     * @return array<string, mixed>
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('station_code')) {
            $this->merge([
                'station_code' => strtoupper(trim($this->string('station_code')->toString())),
            ]);
        }
    }
}
