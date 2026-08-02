<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'sub_type' => 'nullable|string',
            'details' => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'invoice_id.required' => 'ادخل رقم الفاتورة مطلوب',
            'invoice_id.exists' => 'ادخل رقم الفاتورة مطلوب',
            'amount.required' => 'سعر الفاتورة مطلوب',
            'payment_method' => 'نوع الدفع لازم يكون ',

        ];
    }
}
