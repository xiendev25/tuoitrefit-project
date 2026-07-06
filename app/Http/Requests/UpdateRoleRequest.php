<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class UpdateRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
    return [
        // Chú ý dấu phẩy sau chữ name
      'name'  => ['required', 'string', 'max:100', 'unique:roles,name,' . $this->id],
        'point' => ['required', 'int', 'min:-50', 'max:50'],
    ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên chức vụ.',
            'name.unique'   => 'Tên chức vụ đã tồn tại',
            'name.max' => 'Tên chức vụ không được vượt quá 100 ký tự.',
            'point.required' => 'Điểm không được để trống',
            'point.int' => 'Điểm phải là số nguyên',
            'point.min' => 'Điểm không được nhỏ hơn -50',
            'point.max' => 'Điểm không được lớn hơn 50',
        ];
    }
}
