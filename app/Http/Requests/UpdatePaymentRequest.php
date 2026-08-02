<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentRequest extends FormRequest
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
            'invoice_id' => 'sometimes|exists:invoices,id',
            'amount' => 'sometimes|numeric',
            'payment_method' => 'sometimes|string',
            'sub_type' => 'sometimes|string',
            'details' => 'sometimes|string',
        ];
    }
    public function messages(): array
    {
        return [
            'invoice_id' => 'تم تعديل رقم الفاتورة',
            'amount' => 'تم تعديل سعر الفاتورة',
            'payment_method' => 'تم تعديل نوع وسيلة الدفع',
            'sub_type' => 'تم تعديل النوع الفرعي من وسيلة الدفع',
            'details' => 'تم تعديل التفاصيل',
        ];
    }
}
