<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceRequest extends FormRequest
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
            'location'     => ['nullable', 'string', 'max:1000'],
            'status'       => ['required', 'in:0,1'],
        ];
    }
}
