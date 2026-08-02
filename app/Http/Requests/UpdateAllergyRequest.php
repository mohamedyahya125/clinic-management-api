<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAllergyRequest extends FormRequest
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
            'patient_id' => 'sometimes|exists:patients,id',
            'name' => 'sometimes|string',
            'type' => 'sometimes|string',
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => 'تعديل رقم المريض',
            'patient_id.exists' => 'تعديل رقم المريض',
            'name.required' => 'تعديل اسم المريض',
            'type.required' => 'تعديل نوع المرض',
        ];
    }
}
