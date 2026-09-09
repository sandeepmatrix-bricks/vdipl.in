<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Lightweight, dependency-free spam protection for public forms.
 *
 * Layers (defence in depth):
 *   1. Honeypot   – a hidden field real users never fill.
 *   2. Time-trap  – reject forms submitted implausibly fast (bots).
 *   3. Link-flood – reject messages stuffed with URLs.
 *   4. reCAPTCHA  – Google server-side verification.
 *
 * Rate limiting is applied separately via the `throttle` route middleware.
 */
trait SpamGuard
{
    /** Hidden honeypot field name. Must stay in sync with the blade forms. */
    protected string $honeypotField = 'company_website';

    /** Hidden encrypted-timestamp field name. */
    protected string $timeTrapField = 'form_ts';

    /** Minimum seconds a human needs to fill a form. */
    protected int $minFillSeconds = 3;

    /** Max age of a rendered form before we treat it as stale. */
    protected int $maxFormAgeSeconds = 10800; // 3 hours

    /** Max number of links allowed in a free-text message. */
    protected int $maxLinks = 2;

    /**
     * Returns true when the request looks like spam and should be dropped.
     * The optional $messageFields are scanned for link-flooding.
     */
    protected function isSpam(Request $request, array $messageFields = ['user_message', 'message']): bool
    {
        // 1. Honeypot: hidden field must be empty for real users.
        if (filled($request->input($this->honeypotField))) {
            $this->logSpam($request, 'honeypot');
            return true;
        }

        // 2. Time-trap: form submitted too fast or too old.
        $ts = $this->decodedFormTimestamp($request);
        if ($ts !== null) {
            $elapsed = time() - $ts;
            if ($elapsed < $this->minFillSeconds || $elapsed > $this->maxFormAgeSeconds) {
                $this->logSpam($request, "time-trap ({$elapsed}s)");
                return true;
            }
        }

        // 3. Link-flood: too many URLs in a message body.
        foreach ($messageFields as $field) {
            $value = (string) $request->input($field, '');
            if ($value !== '' && $this->countLinks($value) > $this->maxLinks) {
                $this->logSpam($request, 'link-flood');
                return true;
            }
        }

        return false;
    }

    /**
     * Verify Google reCAPTCHA v2. Returns true on success.
     */
    protected function verifyRecaptcha(Request $request): bool
    {
        // reCAPTCHA site keys are bound to the live domain and cannot validate
        // on localhost, so skip verification there to allow local testing.
        // Enforcement stays fully active on the real (production) domain.
        if (in_array($request->getHost(), ['localhost', '127.0.0.1', '::1'], true)) {
            return true;
        }

        $token = $request->input('g-recaptcha-response');
        if (blank($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(10)->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret'   => config('services.recaptcha.secret'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]
            );

            return (bool) ($response->json()['success'] ?? false);
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verify failed: ' . $e->getMessage());
            return false;
        }
    }

    /** Common request metadata stored with every submission. */
    protected function requestMeta(Request $request): array
    {
        return [
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ];
    }

    private function decodedFormTimestamp(Request $request): ?int
    {
        $raw = $request->input($this->timeTrapField);
        if (blank($raw)) {
            return null;
        }
        try {
            return (int) Crypt::decryptString($raw);
        } catch (DecryptException $e) {
            // Tampered / forged token — treat as no timestamp rather than crash.
            return null;
        }
    }

    private function countLinks(string $text): int
    {
        return preg_match_all('/\b(?:https?:\/\/|www\.)/i', $text);
    }

    private function logSpam(Request $request, string $reason): void
    {
        Log::info('Spam blocked', [
            'reason' => $reason,
            'ip'     => $request->ip(),
            'route'  => $request->path(),
        ]);
    }
}
