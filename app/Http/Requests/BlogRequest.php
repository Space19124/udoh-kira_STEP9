<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
{
    public function authorize()
    {
        //ここをtrueにすることで、全ユーザーがこのリクエストを使用可能になります
        return true;
    }

    public function rules()//コントローラで書いたバリデーションルールと同じ
    {
        //フォームバリデーションルールの定義
        return  [
            'title' => 'required|max:255',
            'content' => 'required',
        ];
    }

    public function message()//バリデーションではじかれた場合のエラーメッセージを定義
    {
        //各バリデーションルールに対するエラーメッセージ
        return [
            'title.required' => 'タイトルは必要です。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'content.required' => 'コンテンツは必須です。'
        ];
    }
}
