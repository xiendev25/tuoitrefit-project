<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSocialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'     => ['required', 'string', 'max:255'],
            'social_id' => ['required', 'integer', 'exists:social_icons,id'],
            'username'  => ['nullable', 'string', 'max:255'],
            'status'    => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Tiêu đề không được để trống',
            'social_id.required' => 'Vui lòng chọn loại MXH',
            'social_id.exists'   => 'Loại MXH không hợp lệ',
        ];
    }
}
