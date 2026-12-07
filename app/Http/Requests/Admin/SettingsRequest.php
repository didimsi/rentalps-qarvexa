<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'locale' => ['required', Rule::in(array_keys(config('settings.locales')))],
            'theme' => ['required', Rule::in(array_keys(config('settings.themes')))],
            'timezone' => ['required', Rule::in(array_keys(config('settings.timezones')))],
            'time_format' => ['required', Rule::in(array_keys(config('settings.time_formats')))],
            'branch_name' => ['required', 'string', 'max:100'],
            'node_id' => ['required', 'string', 'max:50'],
            'cluster' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:200'],
            'idle_timeout' => [
                'required',
                'integer',
                'min:'.config('settings.idle_timeout_min'),
                'max:'.config('settings.idle_timeout_max'),
            ],
        ];
    }
}
