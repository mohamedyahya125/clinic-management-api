<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSurgeryRequest extends FormRequest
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
            'year' => 'sometimes|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => ' اختيار صحيح  المريض  صحيح',
            'patient_id.exists' => ' اختيار صحيح  المريض  صحيح',
            'name.required' => ' اسم  العملية  صحيح',
            'year.required' => '  اسم السنة صحيح ',
        ];
    }
}
