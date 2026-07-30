<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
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
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'type' => 'required|string',
            'duration' => 'required|integer',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب اختيار المريض',
            'patient_id.exists' => 'المريض المحدد غير موجود ',
            'doctor_id.required' => 'يجب اختيار الطبيب',
            'doctor_id.exists' => 'الطبيب المحدد غير موجود',
            'appointment_date.required' => 'تاريخ الموعد مطلوب',
            'appointment_time.required' => 'توقيت الموعد مطلوب',
            'type.required' => 'توقيت الموعد مطلوب',
            'status.required' => 'الحالة المطلوبة مطلوب',
            'duration.required' => 'المده المنتظره مطلوب',

        ];
    }
}
