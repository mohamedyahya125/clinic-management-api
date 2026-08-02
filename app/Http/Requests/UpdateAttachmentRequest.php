<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAttachmentRequest extends FormRequest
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
            'title' => 'sometimes|string',
            'type' => 'sometimes|string',
            'notes' => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id' => 'تم تعديل رقم المريض',
            'patient_id.exists' => 'تم تعديل رقم المريض',
            'title' => 'تم تعديل عنوان ',
            'notes' => 'تم تعديل الملاحظات ',
        ];
    }
}
