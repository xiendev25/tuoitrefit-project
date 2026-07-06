
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'activity_name' => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            // Thay 'float' bằng 'numeric' để chấp nhận số thập phân
            'point'         => ['required', 'numeric', 'min:0'], 
            'type'          => ['nullable', 'in:add,sub'],
            'status'        => ['required', 'in:0,1'],
            'is_attendance' => ['required', 'in:0,1']
        ];
    }

    public function messages(): array
    {
        return [
            'activity_name.required' => 'Tên hoạt động không được để trống',
            'point.required'         => 'Điểm là bắt buộc',
            'point.numeric'          => 'Điểm phải là một con số (có thể dùng dấu chấm thập phân)',
            'point.min'              => 'Điểm không được nhỏ hơn 0',
            'type.in'                => 'Loại hoạt động không hợp lệ',
            'status.in'              => 'Trạng thái không hợp lệ',
            'is_attendance.in'       => 'Cho phép điểm danh không hợp lệ'
        ];
    }
}