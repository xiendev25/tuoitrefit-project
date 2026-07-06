<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'     => ['required', 'string', 'max:255'],
            'link'      => ['nullable', 'string', 'max:255'],
            'icon'      => ['nullable', 'string', 'max:255'],
            'position'  => ['required', 'string'],
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'    ],
            'status'    => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'Tiêu đề không được để trống',
            'position.required' => 'Vị trí là bắt buộc',
            'position.string'  => 'Vị trí phải là chuỗi ký tự',
            'status.in'        => 'Trạng thái không hợp lệ',
        ];
    }
}
