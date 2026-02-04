<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->isInstructor() || $this->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Judul kursus wajib diisi',
            'title.max'      => 'Judul kursus maksimal 255 karakter',
        ];
    }
}
