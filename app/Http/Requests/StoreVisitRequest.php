<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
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
            'appointment_id' => 'required|exists:appointments,id',
            'weight' => 'required|string',
            'blood_pressure' => 'required|string',
            'temperature' => 'required|string',
            'reason' => 'required|string',
            'examination' => 'required|string',
            'diagnosis' => 'required|string',
            'notes' => 'nullable|string',
            'recommendations' => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'appointment_id.required' => 'يجب اختيار رقم الموعد',
            'appointment_id.exists' => 'يجب اختيار رقم الموعد',
            'weight.required' => 'يجب ادخل الوزن',
            'blood_pressure.required' => 'يجب ادخل ضغط الدم',
            'temperature.required' => 'يجب ادخل درجة الحرارة',
            'reason.required' => 'يجب ادخل سبب الزيارة',
            'examination.required' => 'يجب ادخل الفحص البدائي',
            'diagnosis.required' => 'يجب ادخل التشخيص ',
            'notes.required' => 'يجب ادخل ملاحظات طبية ',
            'recommendations.required' => 'يجب ادخل توصيات طبية ',
        ];
    }
}
