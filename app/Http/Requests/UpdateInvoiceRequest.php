<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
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
            'amount' => 'sometimes|numeric',
            'status' => 'nullable|string',
            'payment_method' => 'nullable|string'
        ];
    }
    public function messages(): array
    {
        return
            [
                'appointment_id.required' => "يجب اختيار الموعد ",
                'appointment_id.exists' => "الموعد المحدد غير موجود",
                'amount.required' => "المبلغ مطلوب",
                'amount.numeric' => 'المبلغ يجب ان يكون رقما'
            ];
    }
}
