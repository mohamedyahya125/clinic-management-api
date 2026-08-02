<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAttachmentRequest extends FormRequest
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
            'title' => 'required|string',
            'type' => 'required|string',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب اختيار رقم المريض',
            'patient_id.exists' => 'يجب اختيار رقم المريض',
            'title.required' => 'ادخال عنوان صحيح',
            'type.required' => 'ادخال نوع صحيح',
            'file.required' => 'ادخال نوع ملف صحيح',
            'file.mimes' => 'نوع الملف غير مسموح، يجب أن يكون jpg, jpeg, png أو pdf',
            'file.max' => 'حجم الملف كبير جدًا، الحد الأقصى 5 ميجابايت',
        ];
    }
}
