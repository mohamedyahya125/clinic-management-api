<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest  extends FormRequest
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
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'specialty' => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'name' => 'اسم مطلوب',
            'password' => 'كلمة السر مطلوبة',
            'password.required' => 'كلمة السر مطلوبة',
            'password.confirmed' => 'كلمة السر غير متطابق',
            'specialty' => '  التخصص مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.required' => 'البريد الإلكتروني غير صحيح',

        ];
    }
}
