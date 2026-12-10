<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Jangan lupa ini diubah jadi true![cite: 15]
    }

    public function rules(): array
    {
        return [
            'code'        => ['required', 'string', 'max:20', 'unique:courses,code'],
            'name'        => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'instructor'  => ['nullable', 'string', 'max:100'],
            'duration'    => ['nullable', 'string', 'max:60'],
            'syllabus'    => ['nullable', 'string'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'icon'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'video'       => ['nullable', 'file', 'mimes:mp4,webm', 'max:20480'],
            'fee'         => ['required', 'integer', 'min:0'],
            'quota'       => ['required', 'integer', 'between:1,500'],
            'start_date'  => ['required', 'date'],
            'status'      => ['required', 'in:draft,open,closed'],
        ];
    }
}