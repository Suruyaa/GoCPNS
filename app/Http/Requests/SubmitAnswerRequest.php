<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('selected_option'))) {
            $this->merge([
                'selected_option' => strtoupper(trim($this->input('selected_option'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'selected_option' => ['required', 'string', 'in:A,B,C,D,E'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'question_id.required' => 'Nomor soal wajib dikirim.',
            'question_id.exists' => 'Soal tidak ditemukan.',
            'selected_option.required' => 'Pilihan jawaban wajib diisi.',
            'selected_option.in' => 'Pilihan jawaban harus di antara A sampai E.',
        ];
    }
}
