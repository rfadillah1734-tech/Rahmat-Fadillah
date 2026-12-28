<?php

namespace App\Http\Requests\Admin;

use App\Models\TeachingMaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeachingMaterialRequest extends FormRequest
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
            'study_program_id' => ['required', 'integer', Rule::exists('study_programs', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(TeachingMaterial::TYPES))],
            'semester' => ['required', 'integer', 'between:1,8'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
            'file' => array_merge(
                [$this->isMethod('post') ? 'required' : 'nullable'],
                ['file', 'mimes:pdf,docx,pptx', 'extensions:pdf,docx,pptx', 'max:4096'],
            ),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'study_program_id' => 'program studi',
            'title' => 'judul perangkat ajar',
            'type' => 'jenis',
            'semester' => 'semester',
            'author' => 'nama penulis',
            'description' => 'deskripsi',
            'is_published' => 'status penerbitan',
            'file' => 'berkas',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Berkas wajib diunggah saat menambah perangkat ajar.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Berkas harus berformat PDF, DOCX, atau PPTX.',
            'file.extensions' => 'Berkas harus berformat PDF, DOCX, atau PPTX.',
            'file.max' => 'Ukuran berkas maksimal 4 MB.',
            'semester.between' => 'Semester harus antara 1 sampai 8.',
        ];
    }
}
