<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'status'   => ['required', 'in:0,1'],
            'permit'    => ['required', 'in:admin,user'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Tên không được để trống',
            'email.required' => 'Email không được để trống',
            'email.email'    => 'Email không hợp lệ',
            'email.unique'   => 'Email đã tồn tại',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min'      => 'Mật khẩu tối thiểu 6 ký tự',
            'status.required' => 'Trạng thái không được để trống',
            'status.in' => 'Trạng thái không hợp lệ',
            'permit.required' => 'Quyền truy cập không được để trống',
            'permit.in' => 'Quyền truy cập không hợp lệ',
        ];
    }
}
