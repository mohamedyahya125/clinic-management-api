<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMedicationRequest extends FormRequest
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
            'patient_id' => 'required|exists:patients,id',
            'name' => 'required|string',
            'dosage' => 'required|string'
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب ادخل المريض',
            'patient_id.exists' => 'يجب ادخل المريض',
            'name.required' => 'يجب ادخل اسم العلاج',
            'dosage.required' => 'يجب ادخل نوع العلاج',
        ];
    }
}
