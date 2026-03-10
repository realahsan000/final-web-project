<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookAppointmentRequest extends FormRequest
{
    /**
     * Public booking form — always authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_name'     => ['required', 'string', 'max:255'],
            'phone'            => ['required', 'string', 'regex:/^03\d{2}-?\d{7}$/'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => [
                'required',
                'date_format:H:i',
                Rule::unique('appointments')
                    ->where('appointment_date', $this->input('appointment_date')),
            ],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'patient_name.required'           => 'Please enter your name.',
            'phone.required'                  => 'Please enter your phone number.',
            'phone.regex'                     => 'Phone must be a valid Pakistani number (e.g. 0300-1234567).',
            'appointment_date.after_or_equal' => 'Appointment date must be today or a future date.',
            'appointment_time.unique'         => 'This time slot is already booked. Please choose another.',
            'appointment_time.date_format'    => 'Please select a valid time slot.',
        ];
    }
}
