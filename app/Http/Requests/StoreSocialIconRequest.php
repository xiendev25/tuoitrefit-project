<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSocialIconRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'url', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'], // ví dụ: "fa-brands fa-facebook"
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên không được để trống',
            'link.url'      => 'Link không hợp lệ',
        ];
    }
}
