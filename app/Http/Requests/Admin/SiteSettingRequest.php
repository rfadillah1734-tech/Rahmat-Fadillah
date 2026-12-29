<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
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
            'sambutan' => ['required', 'string', 'max:5000'],
            'visi' => ['required', 'string', 'max:2000'],
            'misi' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'sambutan' => 'sambutan rektor',
            'visi' => 'visi',
            'misi' => 'misi',
        ];
    }
}
