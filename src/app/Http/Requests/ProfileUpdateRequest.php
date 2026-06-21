<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }
    public function rules(): array
    {
        $userId = $this->user()->id;
        return [
            'avatar' => 'nullable|image|max:5120|dimensions:min_width=100,min_height=100',
            'name' => 'required|string|max:50',
            'bio' => 'nullable|string|max:160',
            'postal_code' => 'nullable|string|max:8',
            'perfecture' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:50',
            'line1' => 'nullable|string|max:100',
            'line2' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:15',
        ];
    }
    /** 項目名 */
    public function attributes(): array
    {
        return [
            'avatar' => 'プロフィール画像',
            'name' => 'ユーザー名',
            'bio' => '自己紹介',
            'postal_code' => '郵便番号',
            'prefecture' => '都道府県',
            'city' => '市町村',
            'line1' => '番地',
            'line2' => '建物名',
            'phone' => '電話番号',
        ];
    } 
    /** エラーメッセージッセージ */ 
    public function messages(): array
    {
        return [
            'avatar.image' => 'プロフィール画像は画像ファイルを選択して下さい。',
            'avatar.mimes' => 'プロフィール画像はJPEG、PNG、JPG、webp形式でアップロードして下さい。',
            'avatar.max' => 'プロフィール画像は5MB以下でアップロードして下さい。',
            'name.required' => 'ユーザー名を入力して下さい。',
            'name.max' => 'ユーザー名は50文字以内で入力して下さい。',
            'bio.max' => '自己紹介は160文字以内で入力して下さい。',
            'postal_code.required' => '郵便番号を入力して下さい。',
            'postal_code.regex' => '郵便番号は123-4567の形式で入力して下さい。',
            'perfecture.required' => '都道府県を入力して下さい。',
            'perfecture.max' => '都道府県は20文字以内で入力して下さい。',
            'city.required' => '市区町村を入力して下さい。',
            'city.max' => '市町村は50文字以内で入力して下さい。',
            'line1.required' => '番地を入力して下さい。',
            'line1.max' => '番地は100文字以内で入力して下さい。',
            'line2.max' => '建物名100文字以内で入力して下さい。',
            'phone.regex' => '電話番号は0から始まる10桁または11桁で入力して下さい。',
        ];
    }
}    