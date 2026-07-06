<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:30'],
            'message'   => ['required', 'string'],
            'status'    => ['required', 'in:0,1'],
            'reply_id'  => ['nullable', 'integer', 'exists:contacts,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Họ tên không được để trống',
            'email.required'     => 'Email không được để trống',
            'email.email'        => 'Email không hợp lệ',
            'message.required'   => 'Nội dung không được để trống',
            'status.in'          => 'Trạng thái không hợp lệ',
        ];
    }
}
