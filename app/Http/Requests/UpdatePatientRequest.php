<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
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
            'name' => 'sometimes|string',
            'patient_type' => 'sometimes|in:new,returning',
            'nationality' => 'nullable|string',
            'phone' => 'sometimes|string',
            'email' => 'nullable|email'
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المريض مطلوب',
            'patient_type.required' => 'نوع المريض مطلوب',
            'patient_type.in' => 'نوع المريض لازم يكون جديد أو سابق',
            'nationality.required' => 'الجنسية مطلوبة',
            'phone.required' => 'رقم الهاتف مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',

        ];
    }
}
