<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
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
        $announcement = $this->route('announcement');
        $id = is_object($announcement) ? $announcement->getKey() : $announcement;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('announcements', 'slug')->ignore($id)],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul pengumuman',
            'slug' => 'slug',
            'body' => 'isi pengumuman',
            'published_at' => 'tanggal terbit',
        ];
    }
}
