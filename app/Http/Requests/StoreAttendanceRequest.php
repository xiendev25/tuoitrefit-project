<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_code' => ['required', 'regex:/^\d{10}$/', 'exists:students,student_code'],
            'activity_id'  => ['required', 'integer', 'exists:activities,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_code.required' => 'Mã sinh viên là bắt buộc',
            'student_code.regex'    => 'Mã sinh viên phải gồm đúng 10 chữ số',
            'student_code.exists'   => 'Mã sinh viên không tồn tại',
            'activity_id.required'  => 'Hoạt động là bắt buộc',
            'activity_id.exists'    => 'Hoạt động không hợp lệ',
        ];
    }
}
