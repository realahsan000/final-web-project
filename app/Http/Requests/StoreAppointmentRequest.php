<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin or Receptionist may create appointments.
     */
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isReceptionist());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id'       => ['required', 'exists:patients,id'],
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
            'appointment_date.after_or_equal' => 'Appointment date must be today or a future date.',
            'appointment_time.unique'         => 'This time slot is already booked. Please choose another.',
            'appointment_time.date_format'    => 'Time must be in HH:MM format (e.g. 09:00).',
        ];
    }
}
