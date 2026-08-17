<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductContactRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required'
        ];
    }

    public function messages()
    {
        return[
            'name.required' => '名前が入力されていません。',
            'name.max' => '名前は255文字以内で入力してください。',
            'email.required' => 'メールアドレスが入力されていません。',
            'email.max' => 'メールアドレスは255文字以内で入力してください。',
            'content.required' => 'お問い合わせ内容を入力してください。'
        ];
    }
}
