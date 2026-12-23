<?php

namespace App\Services;

use App\Services\SmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AccountNotifier
{
    /**
     * Email login details to a newly registered user.
     * Drivers also receive the same details by SMS.
     */
    public static function registered(
        string $email,
        string $name,
        string $password,
        string $role,
        ?string $company = null,
        ?string $phone = null,
        bool $sms = false
    ): string {
        $loginUrl = $company
            ? route('company.login', ['company_name' => $company])
            : url('/login');

        $notes = [];

        try {
            Mail::send('emails.user_registered', [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'company' => $company,
                'loginUrl' => $loginUrl,
            ], function ($message) use ($email, $role) {
                $message->to($email)
                    ->subject('Vehicle Management System - Your ' . $role . ' account is ready');
            });
            $notes[] = 'Login details were emailed to ' . $email . '.';
        } catch (\Throwable $e) {
            Log::error('Registration email failed for ' . $email . ': ' . $e->getMessage());
            $notes[] = 'The account was created, but the email to ' . $email . ' could not be sent.';
        }

        if ($sms) {
            $notes[] = self::sendDriverSms($phone, $name, $email, $password, $loginUrl);
        }

        return ' ' . implode(' ', $notes);
    }

    protected static function sendDriverSms(?string $phone, string $name, string $email, string $password, string $loginUrl): string
    {
        if (!$phone) {
            return 'SMS was not sent because the driver has no phone number.';
        }

        $message = app()->getLocale() === 'am'
            ? "ሰላም {$name}፣ የአሽከርካሪ መለያዎ ተፈጥሯል።\nኢሜይል: {$email}\nየይለፍ ቃል: {$password}\nመግቢያ: {$loginUrl}"
            : "Hello {$name}, your driver account is ready.\nEmail: {$email}\nPassword: {$password}\nLogin: {$loginUrl}";

        try {
            (new SmsService())->send($phone, $message);
            return 'SMS was sent to ' . $phone . '.';
        } catch (\Throwable $e) {
            Log::error('Driver registration SMS failed: ' . $e->getMessage());
            return 'SMS to ' . $phone . ' could not be sent.';
        }
    }
}
