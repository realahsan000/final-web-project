<?php

namespace App\Services;

use App\Models\SmsNotification;
use Illuminate\Support\Facades\Log;
use Twilio\Http\CurlClient;
use Twilio\Rest\Client as TwilioClient;
use Exception;

class SmsService
{
    /**
     * Send an SMS message and log it in the database.
     */
    public function send(string $phoneNumber, string $message, ?int $patientId = null): SmsNotification
    {
        // Create the SMS record with pending status
        $sms = SmsNotification::create([
            'patient_id'    => $patientId,
            'phone_number'  => $phoneNumber,
            'message'       => $message,
            'status'        => SmsNotification::STATUS_PENDING,
        ]);

        // Attempt to send
        return $this->attemptSend($sms);
    }

    /**
     * Resend a previously failed SMS.
     */
    public function resend(SmsNotification $sms): SmsNotification
    {
        // Reset status to pending before retrying
        $sms->update([
            'status'            => SmsNotification::STATUS_PENDING,
            'provider_response' => null,
            'sent_at'           => null,
        ]);

        return $this->attemptSend($sms);
    }

    /**
     * Attempt to send the SMS via the configured provider.
     */
    protected function attemptSend(SmsNotification $sms): SmsNotification
    {
        // Check if SMS sending is enabled
        if (! config('sms.enabled')) {
            Log::info('SMS (log mode)', [
                'to'      => $sms->phone_number,
                'message' => $sms->message,
            ]);

            $sms->update([
                'status'            => SmsNotification::STATUS_SENT,
                'provider_response' => 'Logged locally (SMS sending disabled)',
                'sent_at'           => now(),
            ]);

            return $sms;
        }

        try {
            $result = $this->sendViaTwilio($sms->phone_number, $sms->message);

            $sms->update([
                'status'            => SmsNotification::STATUS_SENT,
                'provider_response' => $result,
                'sent_at'           => now(),
            ]);
        } catch (Exception $e) {
            Log::error('SMS sending failed', [
                'sms_id'  => $sms->id,
                'phone'   => $sms->phone_number,
                'error'   => $e->getMessage(),
            ]);

            $sms->update([
                'status'            => SmsNotification::STATUS_FAILED,
                'provider_response' => $e->getMessage(),
            ]);
        }

        return $sms;
    }

    /**
     * Send SMS via Twilio API using the official SDK.
     *
     * @throws Exception
     */
    protected function sendViaTwilio(string $phoneNumber, string $message): string
    {
        $sid    = config('sms.twilio_sid');
        $token  = config('sms.twilio_auth_token');
        $msgSid = config('sms.twilio_messaging_service_sid');

        if (empty($sid) || empty($token)) {
            throw new Exception('Twilio SID or Auth Token is not configured.');
        }

        $httpClient = new CurlClient([
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        $twilio = new TwilioClient($sid, $token, null, null, $httpClient);

        $params = ['body' => $message];

        // Use MessagingServiceSid if configured, otherwise use sender_id as From
        if (! empty($msgSid)) {
            $params['messagingServiceSid'] = $msgSid;
        } else {
            $from = config('sms.sender_id');
            if (empty($from)) {
                throw new Exception('SMS sender ID (From number) is not configured.');
            }
            $params['from'] = $from;
        }

        // Format phone to E.164 before sending
        $formattedPhone = self::formatPhoneE164($phoneNumber);

        $twilioMessage = $twilio->messages->create($formattedPhone, $params);

        return 'SID: ' . $twilioMessage->sid . ' | Status: ' . $twilioMessage->status;
    }

    /**
     * Format a phone number to E.164 international format.
     * Converts local Pakistani numbers (03xx) to +923xx.
     */
    public static function formatPhoneE164(string $phone): string
    {
        // Remove spaces, dashes, dots
        $phone = preg_replace('/[\s\-\.\(\)]/', '', $phone);

        $countryCode = config('sms.default_country_code', '92');

        // Already in international format with +
        if (str_starts_with($phone, '+')) {
            return $phone;
        }

        // Starts with country code without + (e.g., 923198509625)
        if (str_starts_with($phone, $countryCode)) {
            return '+' . $phone;
        }

        // Local format starting with 0 (e.g., 03198509625 → +923198509625)
        if (str_starts_with($phone, '0')) {
            return '+' . $countryCode . substr($phone, 1);
        }

        // No leading 0 or country code — assume it needs country code
        return '+' . $countryCode . $phone;
    }

    /**
     * Validate a phone number format (basic check).
     */
    public static function isValidPhone(?string $phone): bool
    {
        if (empty($phone)) {
            return false;
        }

        // Allow digits, spaces, dashes, plus sign — minimum 10 chars
        return (bool) preg_match('/^[\+]?[\d\s\-]{10,15}$/', $phone);
    }
}
