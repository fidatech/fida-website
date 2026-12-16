<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Moves the public WhatsApp contact to +12312934215.
 *
 * The admin-saved setting overrides the server .env (which deploys do not touch), so the new
 * number is written there. The general settings row is created if it does not exist yet;
 * every other field in it keeps falling back to the .env and config.
 */
return new class extends Migration
{
    private const NEW = '12312934215';

    private const OLD = '93784006200';

    public function up(): void
    {
        $this->setWhatsapp(self::NEW);
    }

    public function down(): void
    {
        $this->setWhatsapp(self::OLD);
    }

    private function setWhatsapp(string $number): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $setting = DB::table('site_settings')->select(['id', 'value'])->where('key', 'website.general')->first();

        if (! $setting) {
            // Test databases start without saved settings, and tests rely on that.
            if (app()->environment('testing')) {
                return;
            }

            DB::table('site_settings')->insert([
                'group' => 'general',
                'key' => 'website.general',
                'value' => json_encode(['whatsapp' => $number]),
                'type' => 'json',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        $value = is_string($setting->value) ? (json_decode($setting->value, true) ?: []) : [];
        $value['whatsapp'] = $number;

        DB::table('site_settings')->where('id', $setting->id)->update([
            'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ]);
    }
};
