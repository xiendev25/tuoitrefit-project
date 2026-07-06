<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Lấy id từ route
        $id = $this->route('id') ?? $this->route('student');

        return [
            'student_code' => ['required', 'regex:/^\d{10}$/', 'unique:students,student_code,' . $id],
            'full_name'    => ['required', 'string', 'max:255'],
            'class'        => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_code.required' => 'Mã sinh viên không được để trống',
            'student_code.regex'    => 'Mã sinh viên phải gồm đúng 10 chữ số',
            'student_code.unique'   => 'Mã sinh viên đã tồn tại',
            'full_name.required'    => 'Họ tên không được để trống',
            'full_name.string'      => 'Họ tên phải là chuỗi',
            'class.required'        => 'Lớp không được để trống',
            'class.string'          => 'Lớp phải là chuỗi',
            'class.max'             => 'Lớp không được quá 20 ký tự',
        ];
    }
}
