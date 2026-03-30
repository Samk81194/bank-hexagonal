<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendWelcomeEmail(string $email, string $holderName, string $accountNumber, string $cardNumber): void
    {
        // We use the Resend SDK directly to ensure it works regardless of Laravel's mailer config
        $resend = \Resend::client(env('RESEND_API_KEY'));

        try {
            $response = $resend->emails->send([
                'from' => env('MAIL_FROM_NAME', 'Bank_app') . ' <' . env('MAIL_FROM_ADDRESS', 'onboarding@resend.dev') . '>',
                'to' => [$email],
                'subject' => 'Bienvenue chez AKWABA BANK - Votre compte est ouvert !',
                'html' => view('emails.account-created', [
                    'holder_name' => $holderName,
                    'account_number' => $accountNumber,
                    'card_number' => $cardNumber
                ])->render(),
            ]);

            Log::info("Email sent successfully via Resend. ID: " . $response->id);
        } catch (\Exception $e) {
            Log::error("Failed to send welcome email via Resend: " . $e->getMessage(), [
                'recipient' => $email,
                'from' => env('MAIL_FROM_ADDRESS'),
                'exception' => $e
            ]);
        }
    }
}
