<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEmergencyContactRequest extends FormRequest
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
            'name' => 'sometimes|string',
            'relationship' => 'sometimes|string',
            'phone' => 'sometimes|string',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'اسم مرافق المريض ',
            'relationship.required' => 'صلة القرابة المريض ',
            'phone.required' => 'رقم الهاتف ',

        ];
    }
}
