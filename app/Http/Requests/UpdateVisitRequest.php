<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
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
            'appointment_id' => 'sometimes|exists:appointments,id',
            'weight' => 'sometimes|string',
            'blood_pressure' => 'sometimes|string',
            'temperature' => 'sometimes|string',
            'reason' => 'sometimes|string',
            'examination' => 'sometimes|string',
            'diagnosis' => 'sometimes|string',
            'notes' => 'sometimes|string',
            'recommendations' => 'sometimes|string',
        ];
    }
    public function messages(): array
    {
        return [
            'appointment_id.required' => 'تم تعديل رقم الموعد',
            'weight' => 'تم تعديل الوزن',
            'blood_pressure' => 'تم تعديل ضغط الدم',
            'temperature' => 'تم تعديل درجة الحرارة',
            'reason' => 'تم تعديل سبب الزيارة',
            'examination' => 'تم تعديل الفحس المبدئي',
            'diagnosis' => 'تم تعديل التشخيص ',
            'notes' => 'تم تعديل الملاحظات الطبية',
            'recommendations' => 'تم تعديل توصيات الطبية',
        ];
    }
}
