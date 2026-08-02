<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateInsuranceInfoRequest extends FormRequest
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
            'membership_number' => 'sometimes|string',
            'company_name' => 'sometimes|string',
            'expiry_date' => 'sometimes|date',
            'coverage_percentage' => 'sometimes|integer',
        ];
    }
    #[Override]
    public function messages(): array
    {
        return [
            'patient_id.required' => ' اختيار صحيح  المريض  صحيح',
            'membership_number.required' => ' اسم  المرافق صحيح صحيح',
            'company_name.required' => 'اسم الشركة صحيح ',
            'expiry_date.required' => 'تاريخ انتهاء صحيح',
            'coverage_percentage.required' => 'نسبة التغطية صحيح',
        ];
    }
}
