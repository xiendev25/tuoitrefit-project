<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'   => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'link'    => ['nullable', 'string', 'max:255'],
            'status'  => ['required', 'in:0,1'],
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống',
            'title.string'   => 'Tiêu đề phải là chuỗi ký tự',
            'title.max'      => 'Tiêu đề không được vượt quá 255 ký tự',
            'content.string' => 'Nội dung phải là chuỗi ký tự',
            'link.string'    => 'Link phải là chuỗi ký tự',
            'link.max'       => 'Link không được vượt quá 255 ký tự',
            'status.in'      => 'Trạng thái không hợp lệ',
        ];
    }
}
