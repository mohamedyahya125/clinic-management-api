<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEmergencyContactRequest extends FormRequest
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
            'phone' => 'required|string',
            'relationship' => 'required|string',
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => ' اختيار  المريض  مطلوب',
            'name.required' => ' اسم مرافق المريض مطلوب',
            'relationship.required' => 'صلة القرابة ',
            'phone.required' => 'رقم الهاتف مطلوب',

        ];
    }
}
