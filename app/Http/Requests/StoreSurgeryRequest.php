<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSurgeryRequest extends FormRequest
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
            'year' => 'required|integer'
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب ادخال رقم المريض',
            'patient_id.exists' => 'يجب ادخال رقم المريض',
            'name.required' => 'يجب ادخال اسم العملية',
            'year.required' => 'يجب ادخال سنة العملية',

        ];
    }
}
