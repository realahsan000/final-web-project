<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SMS Enabled
    |--------------------------------------------------------------------------
    |
    | When disabled, SMS messages will be logged but not sent to Twilio.
    | Useful for development/testing environments.
    |
    */
    'enabled' => env('SMS_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Twilio Credentials
    |--------------------------------------------------------------------------
    */
    'twilio_sid'                    => env('TWILIO_SID', ''),
    'twilio_auth_token'             => env('TWILIO_AUTH_TOKEN', ''),
    'twilio_messaging_service_sid'  => env('TWILIO_MESSAGING_SERVICE_SID', ''),

    /*
    |--------------------------------------------------------------------------
    | Sender ID / From Number
    |--------------------------------------------------------------------------
    |
    | The phone number or sender ID to send SMS from.
    | Only used if MessagingServiceSid is not set.
    |
    */
    'sender_id' => env('SMS_SENDER_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Default Country Code
    |--------------------------------------------------------------------------
    |
    | Used to convert local phone numbers (e.g. 03xx) to E.164 format (+923xx).
    |
    */
    'default_country_code' => env('SMS_COUNTRY_CODE', '92'),

];
