<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.africastalking.api_key'))
            && !empty(config('services.africastalking.username'));
    }

    /**
     * Envoie un SMS via Africa's Talking.
     * Le numéro doit être au format international : +221XXXXXXXXX
     */
    public function send(string $phone, string $message): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('SMS non envoyé : Africa\'s Talking non configuré.');
            return false;
        }

        $phone = $this->formatPhone($phone);
        if (!$phone) return false;

        $apiKey   = config('services.africastalking.api_key');
        $username = config('services.africastalking.username');
        $senderId = config('services.africastalking.sender_id') ?: null;
        $isSandbox = config('services.africastalking.env') === 'sandbox';

        $endpoint = $isSandbox
            ? 'https://api.sandbox.africastalking.com/version1/messaging'
            : 'https://api.africastalking.com/version1/messaging';

        $payload = array_filter([
            'username' => $username,
            'to'       => $phone,
            'message'  => $message,
            'from'     => $senderId,
        ]);

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'apiKey' => $apiKey,
                    'Accept' => 'application/json',
                ])
                ->asForm()
                ->post($endpoint, $payload);

            if ($response->successful()) {
                $recipients = $response->json('SMSMessageData.Recipients') ?? [];
                foreach ($recipients as $recipient) {
                    if (($recipient['status'] ?? '') !== 'Success') {
                        Log::warning('SMS AT status inattendu', $recipient);
                        return false;
                    }
                }
                return true;
            }

            Log::error('Erreur SMS AT', ['status' => $response->status(), 'body' => $response->body()]);
            return false;

        } catch (\Throwable $e) {
            Log::error('Exception SMS AT : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Normalise un numéro vers E.164 en supposant le Sénégal (+221) si pas de préfixe.
     */
    public function formatPhone(string $phone): ?string
    {
        $phone = preg_replace('/[\s\-\.\(\)]/', '', $phone);

        if (str_starts_with($phone, '+')) {
            return $phone;
        }

        if (str_starts_with($phone, '00')) {
            return '+' . substr($phone, 2);
        }

        if (str_starts_with($phone, '221')) {
            return '+' . $phone;
        }

        // Numéro local sénégalais (7 ou 8 chiffres)
        return '+221' . ltrim($phone, '0');
    }

    /**
     * Numéro WhatsApp au format wa.me (sans le +).
     */
    public function whatsappNumber(string $phone): string
    {
        return ltrim($this->formatPhone($phone) ?? $phone, '+');
    }
}
