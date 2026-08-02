<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreInsuranceInfoRequest extends FormRequest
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
            'membership_number' => 'required|string',
            'company_name' => 'required|string',
            'expiry_date' => 'required|date',
            'coverage_percentage' => 'required|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => ' اختيار  المريض  مطلوب',

            'patient_id.exists' => 'اختيار المريض المناسب',
            'membership_number.required' => ' اسم  المرافق مطلوب',
            'company_name.required' => 'اسم الشركة  ',
            'expiry_date.required' => 'تاريخ انتهاء مطلوب',
            'coverage_percentage.required' => 'نسبة التغطية مطلوب',
        ];
    }
}
