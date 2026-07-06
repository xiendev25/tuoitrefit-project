<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePioneerDueController extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_code' => ['required', 'digits:10', 'exists:students,student_code'],
            'year'         => ['required', 'integer', 'digits:4'],
            'note'         => ['nullable', 'string', 'max:1000'],
        ];
    }
    public function messages(): array
    {
        return [
            'student_code.required' => 'Vui lòng nhập MSSV.',
            'student_code.digits'   => 'MSSV phải gồm 10 chữ số.',
            'student_code.exists'   => 'Không tìm thấy sinh viên với MSSV đã nhập.',
            'year.required'         => 'Vui lòng nhập năm.',
            'year.integer'          => 'Năm không hợp lệ.',
            'year.digits'           => 'Năm phải có 4 chữ số.',
            'note.max'              => 'Ghi chú tối đa 1000 ký tự.',
        ];
    }
}
