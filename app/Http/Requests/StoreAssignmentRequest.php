<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'required|date|after:now',
        ];
    }

    public function messages()
    {
        return [
            'title.required'    => 'Judul tugas wajib diisi',
            'title.max'         => 'Judul tugas maksimal 255 karakter',
            'due_date.required' => 'Tanggal deadline wajib diisi',
            'due_date.date'     => 'Format tanggal tidak valid',
            'due_date.after'    => 'Tanggal deadline harus setelah sekarang',
        ];
    }
}
