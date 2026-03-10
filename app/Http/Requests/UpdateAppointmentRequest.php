<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin or Receptionist may update appointments.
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
        $appointment = $this->route('appointment');

        return [
            'appointment_date' => ['sometimes', 'required', 'date', 'after_or_equal:today'],
            'appointment_time' => [
                'sometimes',
                'required',
                'date_format:H:i',
                Rule::unique('appointments')
                    ->where('appointment_date', $this->input('appointment_date', $appointment->appointment_date->toDateString()))
                    ->ignore($appointment->id),
            ],
            'status'           => [
                'sometimes',
                'required',
                Rule::in([
                    Appointment::STATUS_PENDING,
                    Appointment::STATUS_CONFIRMED,
                    Appointment::STATUS_COMPLETED,
                    Appointment::STATUS_CANCELLED,
                ]),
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
            'status.in'                       => 'Invalid appointment status.',
        ];
    }
}
