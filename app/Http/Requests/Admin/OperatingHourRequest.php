<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OperatingHourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Formulir jam operasional mengirim 7 baris sekaligus, satu per hari.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'days' => ['required', 'array', 'size:7'],
            'days.*.day_of_week' => ['required', 'integer', 'between:0,6', 'distinct'],
            'days.*.open_time' => ['required', 'date_format:H:i'],
            'days.*.close_time' => ['required', 'date_format:H:i'],
            'days.*.is_closed' => ['nullable', 'boolean'],
            'days.*.note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'days.required' => __('Data jam operasional belum dikirim.'),
            'days.size' => __('Jam operasional harus lengkap untuk 7 hari.'),
            'days.*.day_of_week.between' => __('Hari tidak dikenal.'),
            'days.*.day_of_week.distinct' => __('Hari tidak boleh dobel.'),
            'days.*.open_time.required' => __('Jam buka wajib diisi.'),
            'days.*.open_time.date_format' => __('Jam buka harus format HH:MM.'),
            'days.*.close_time.required' => __('Jam tutup wajib diisi.'),
            'days.*.close_time.date_format' => __('Jam tutup harus format HH:MM.'),
            'days.*.note.max' => __('Catatan maksimal 255 karakter.'),
        ];
    }

    /**
     * Jam tutup lebih kecil dari jam buka itu sah, karena shift malam
     * melewati tengah malam (mis. 12:00 - 02:00). Yang tidak sah baru
     * jam buka sama dengan jam tutup.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach ($this->input('days', []) as $index => $day) {
                if (! is_array($day) || ! empty($day['is_closed'])) {
                    continue;
                }

                if (($day['open_time'] ?? null) === ($day['close_time'] ?? null)) {
                    $validator->errors()->add(
                        "days.{$index}.close_time",
                        __('Jam buka dan jam tutup tidak boleh sama. Shift yang melewati tengah malam tetap boleh, mis. 12:00 - 02:00.'),
                    );
                }
            }
        });
    }
}
