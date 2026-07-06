<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class StoreSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'           => ['nullable', 'string', 'max:255'],
            'email'           => ['nullable', 'email', 'max:255'],
            'metaDescription' => ['nullable', 'string'],
            'metaKeywords'    => ['nullable', 'string'],

            'favicon'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:1024'],
            'metaImage' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'string'  => ':attribute phải là một chuỗi.',
            'numeric' => ':attribute phải là một số.',
            'email'   => ':attribute không đúng định dạng email.',
            'file'    => ':attribute phải là một tệp tin.',

            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',

            'email.max' => 'Email không được vượt quá 255 ký tự.',
            'favicon.mimes'   => 'Favicon phải có định dạng: jpg, jpeg, png, webp, svg, ico.',
            'favicon.max'     => 'Favicon không được vượt quá 1MB (1024KB).',

            'metaImage.mimes' => 'Meta Image phải có định dạng: jpg, jpeg, png, webp.',
            'metaImage.max'   => 'Meta Image không được vượt quá 4MB (4096KB).',
        ];
    }
}
