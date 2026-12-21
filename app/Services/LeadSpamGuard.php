<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadBlock;

/**
 * Scores a website enquiry for spam. A lead at or above THRESHOLD is saved with status
 * "spam": it stays out of the pipeline, sends no notification, and can still be restored
 * from the Spam view if it was a real enquiry.
 *
 * A single weak signal (for example a browser with JavaScript off, or one link) never
 * reaches the threshold on its own.
 */
class LeadSpamGuard
{
    public const THRESHOLD = 5;

    /** Phrases typical of SEO, marketing and scam form spam. */
    private const PHRASES = [
        'seo', 'backlink', 'guest post', 'first page of google', 'rank your website', 'ranking on google',
        'google ranking', 'search engine ranking', 'increase your traffic', 'website traffic', 'more traffic',
        'organic traffic', 'domain authority', 'lead generation', 'email list', 'marketing services',
        'digital marketing agency', 'social media marketing', 'virtual assistant', 'white label',
        'hire dedicated', 'dedicated developers', 'outsourcing', 'explainer video', 'youtube views',
        'instagram followers', 'crypto', 'bitcoin', 'forex', 'casino', 'betting', 'viagra', 'cialis',
        'payday loan', 'business loan', 'investment opportunity', 'porn', 'dating', 'onlyfans',
        'unsubscribe', 'opt out', 'opt-out', 'this is not spam', 'not a spam', 'limited time offer',
        'special offer', 'click here', 'act now', 'free trial', 'cheap price', 'whatsapp me at',
    ];

    private const DISPOSABLE_DOMAINS = [
        'mailinator.com', 'yopmail.com', 'guerrillamail.com', 'sharklasers.com', 'temp-mail.org',
        'tempmail.com', '10minutemail.com', 'trashmail.com', 'getnada.com', 'dispostable.com',
        'maildrop.cc', 'mohmal.com', 'emailondeck.com', 'fakeinbox.com',
    ];

    /**
     * @param  array<string, mixed>  $data  The validated lead fields.
     * @param  int|null  $elapsedMs  Milliseconds between the form loading and being sent, as
     *                               reported by the page script; null when JavaScript did not run.
     * @param  bool  $checkHistory  Compare against earlier leads (off when re-scanning old leads).
     * @return array{score: int, reasons: list<string>, spam: bool}
     */
    public function assess(array $data, ?string $ip = null, ?int $elapsedMs = null, bool $checkHistory = true, ?int $ignoreLeadId = null): array
    {
        $score = 0;
        $reasons = [];
        $add = function (int $points, string $reason) use (&$score, &$reasons): void {
            $score += $points;
            $reasons[] = $reason;
        };

        $name = trim((string) ($data['name'] ?? ''));
        $company = trim((string) ($data['company'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $phone = preg_replace('/\D+/', '', (string) ($data['phone'] ?? ''));
        $text = $name."\n".$company."\n".$message;

        if ($block = LeadBlock::matching($email, $phone, $ip)) {
            $add(10, 'Blocked sender ('.$block->type.')');
        }

        if ($elapsedMs === null) {
            $add(2, 'Sent without JavaScript');
        } elseif ($elapsedMs < 3000) {
            $add(4, 'Sent within 3 seconds of opening the page');
        }

        // Email addresses are not counted as links.
        $linkText = preg_replace('/\S+@\S+/u', '', $text);
        $links = preg_match_all('~(https?://|www\.|\[url|<a\s|\b[a-z0-9-]+\.(?:com|net|org|ru|cn|xyz|top|online|site|info|biz)\b/?)~i', $linkText);
        if ($links >= 2) {
            $add(5, $links.' links in the enquiry');
        } elseif ($links === 1) {
            $add(2, 'Link in the enquiry');
        }

        if (preg_match('~(https?://|www\.|@|\.com\b)~i', $name)) {
            $add(5, 'Link or email address in the name');
        }

        $letters = preg_match_all('/\p{L}/u', $message);
        $foreign = preg_match_all('/[\p{Cyrillic}\p{Han}\p{Hiragana}\p{Katakana}\p{Hangul}\p{Thai}\p{Greek}\p{Hebrew}]/u', $message);
        if ($letters > 0 && $foreign / $letters > 0.3) {
            $add(5, 'Written in a language the site does not use');
        }

        $haystack = ' '.mb_strtolower(preg_replace('/\s+/u', ' ', $text)).' ';
        $hits = [];
        foreach (self::PHRASES as $phrase) {
            if (preg_match('/(?<![\p{L}\p{N}])'.preg_quote($phrase, '/').'(?![\p{L}\p{N}])/u', $haystack)) {
                $hits[] = $phrase;
            }
        }
        if ($hits !== []) {
            $add(min(6, 2 * count($hits)), 'Spam phrases: '.implode(', ', array_slice($hits, 0, 4)));
        }

        if ($email !== '' && in_array(substr(strrchr($email, '@') ?: '', 1), self::DISPOSABLE_DOMAINS, true)) {
            $add(3, 'Disposable email address');
        }

        if (preg_match('/\S{45,}/u', preg_replace('~https?://\S+~i', '', $message))) {
            $add(2, 'Unbroken string of characters');
        }

        if ($checkHistory) {
            $this->history($email, $phone, $ip, $message, $ignoreLeadId, $add);
        }

        return ['score' => $score, 'reasons' => $reasons, 'spam' => $score >= self::THRESHOLD];
    }

    private function history(string $email, string $phone, ?string $ip, string $message, ?int $ignoreLeadId, callable $add): void
    {
        $recent = Lead::query()
            ->when($ignoreLeadId, fn ($query) => $query->whereKeyNot($ignoreLeadId))
            ->where('created_at', '>=', now()->subDays(30));

        if ($message !== '' && (clone $recent)->where('message', $message)->exists()) {
            $add(5, 'Same message sent before');
        }

        if ($ip && (clone $recent)->where('ip_address', $ip)->where('created_at', '>=', now()->subDay())->count() >= 3) {
            $add(4, 'Several enquiries from the same address today');
        }

        $sameSender = (clone $recent)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->where(function ($query) use ($email, $phone): void {
                $query->whereRaw('1 = 0');
                if ($email !== '') {
                    $query->orWhere('email', $email);
                }
                if ($phone !== '') {
                    $query->orWhere('phone', 'like', '%'.substr($phone, -9));
                }
            })
            ->exists();

        if ($sameSender) {
            $add(3, 'Same sender within 10 minutes');
        }
    }
}
