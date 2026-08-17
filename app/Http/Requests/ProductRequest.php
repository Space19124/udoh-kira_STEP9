<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize() : bool
    {
        return true;
    }


    /**
     * Get the validation rules that apply to the request.
     *
     *  ValidationRule|array<mixed>|string>
     */
    public function rules() :array
    {
        return [
            //
            'name'=>'required|string|max:255',
            'content'=>'required',
            'price'=>'required|integer|min:0',
            'stock'=>'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ];
    }

    public function messages(){
        return[
            'name.required' => '商品名の入力がありません。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'content.required' => '商品詳細の入力がありません。',
            'price.required' => '価格の入力がありません。',
            'price.min' => '価格は0以上で入力してください。',
            'price.integer' => '価格は整数で入力してください。',
            'stock.required' => '在庫数の入力がありません。',
            'stock.min' => '在庫数は0以上で入力してください。',
            'stock.integer' => '在庫数は整数で入力してください。',
        ];
    }
}
