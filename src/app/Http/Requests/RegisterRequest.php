<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize() : bool
    {
        return true;
    }
    public function rules() : array 
    {
        return [
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8|same:password',
        ];
    }
    public function attributes() : array
    {
        return [
            'name' => 'お名前',
            'email' => 'メールアドレス',
            'password' => 'パスワード',
            'password_confirmation' => '確認用パスワード',
        ];
    }
    public function messages() : array
    {
        return [
        'name.required' => ':お名前を入力して下さい。',
        'email.required' => ':メールアドレスを入力して下さい。',
        'email.email' => ':メールアドレスはメール形式で入力して下さい。',
        'password.required' => ':パスワードを入力して下さい。',
        'password.min' => ':パスワードは8文字以上でなければなりません。',
        'password.confirmed' => ':パスワードが一致しません。',
        'password_confirmation.required' => ':確認用パスワードを入力して下さい。',
        'password_confirmation.min' => ':確認用パスワードは8文字以上でなければなりません。',
        'password_confirmation.same' => ':確認用パスワードが一致しません。',
    ];
    }
}