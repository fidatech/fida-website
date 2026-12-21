<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A sender whose future enquiries go straight to spam: an email, email domain, phone or IP address. */
class LeadBlock extends Model
{
    public const TYPES = ['email', 'domain', 'phone', 'ip'];

    protected $fillable = ['type', 'value', 'reason', 'created_by'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function normalize(string $type, string $value): string
    {
        $value = mb_strtolower(trim($value));

        return match ($type) {
            'phone' => substr(preg_replace('/\D+/', '', $value), -9),
            'domain' => ltrim(str_contains($value, '@') ? substr(strrchr($value, '@'), 1) : $value, '@'),
            default => $value,
        };
    }

    public static function matching(?string $email, ?string $phone, ?string $ip): ?self
    {
        $email = $email ? self::normalize('email', $email) : '';
        $domain = $email !== '' ? self::normalize('domain', $email) : '';
        $phone = $phone ? self::normalize('phone', $phone) : '';

        $pairs = array_filter([
            'email' => $email,
            'domain' => $domain,
            'phone' => strlen($phone) >= 7 ? $phone : '',
            'ip' => (string) $ip,
        ]);

        if ($pairs === []) {
            return null;
        }

        return self::query()
            ->where(function ($query) use ($pairs): void {
                foreach ($pairs as $type => $value) {
                    $query->orWhere(fn ($query) => $query->where('type', $type)->where('value', $value));
                }
            })
            ->first();
    }

    /** Blocks the senders of the given leads (email and phone, plus IP when known). */
    public static function blockSendersOf(iterable $leads, ?int $userId): int
    {
        $created = 0;

        foreach ($leads as $lead) {
            $entries = array_filter([
                'email' => $lead->email ? self::normalize('email', $lead->email) : null,
                'phone' => $lead->phone && strlen(self::normalize('phone', $lead->phone)) >= 7 ? self::normalize('phone', $lead->phone) : null,
                'ip' => $lead->ip_address,
            ]);

            foreach ($entries as $type => $value) {
                $block = self::query()->firstOrCreate(
                    ['type' => $type, 'value' => $value],
                    ['reason' => 'Spam enquiry #'.$lead->id, 'created_by' => $userId],
                );
                $created += $block->wasRecentlyCreated ? 1 : 0;
            }
        }

        return $created;
    }
}
