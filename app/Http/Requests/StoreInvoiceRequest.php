<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()->role->name, ['Admin', 'Receptionist']);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'lab_report_id' => ['nullable', 'exists:lab_reports,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.type' => ['required', 'in:test,package'],
            'items.*.id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],

            'discount_type' => ['nullable', 'in:percentage,fixed'],
            'discount_value' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
            // If Receptionist, restrict discount to e.g., max 15% or a flat small amount
            if (auth()->user()->role->name === 'Receptionist') {
                if ($this->discount_type === 'percentage' && $value > 15) {
                    $fail('Receptionists cannot apply a discount greater than 15%. Keep it under 15% or contact an Admin.');
                }
                if ($this->discount_type === 'fixed' && $value > 1000) {
                    $fail('Receptionists cannot apply a fixed discount greater than 1000 Rs. Contact an Admin.');
                }
            }
        }],
        ];
    }
}
