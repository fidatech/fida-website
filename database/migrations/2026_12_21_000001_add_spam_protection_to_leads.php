<?php

use App\Services\LeadSpamGuard;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds spam scoring and a sender blocklist to website leads, then re-checks the enquiries
 * still marked "new" and moves the ones that read as spam to the Spam stage. Nothing is
 * deleted: a lead moved by mistake can be restored from the Spam view.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table): void {
            $table->string('ip_address', 45)->nullable()->after('utm_campaign')->index();
            $table->string('user_agent', 255)->nullable()->after('ip_address');
            $table->unsignedSmallInteger('spam_score')->default(0)->after('status');
            $table->json('spam_reasons')->nullable()->after('spam_score');
        });

        Schema::create('lead_blocks', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 10);
            $table->string('value', 190);
            $table->string('reason', 190)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['type', 'value']);
        });

        $guard = new LeadSpamGuard;

        DB::table('leads')->where('status', 'new')->orderBy('id')->each(function (object $lead) use ($guard): void {
            // Old leads have no timing or IP data, so only what they say is judged.
            $result = $guard->assess((array) $lead, null, 60_000, checkHistory: false);

            if ($result['spam']) {
                DB::table('leads')->where('id', $lead->id)->update([
                    'status' => 'spam',
                    'spam_score' => $result['score'],
                    'spam_reasons' => json_encode(array_merge(['Moved by the December 2026 spam check'], $result['reasons'])),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_blocks');

        Schema::table('leads', function (Blueprint $table): void {
            $table->dropIndex(['ip_address']);
            $table->dropColumn(['ip_address', 'user_agent', 'spam_score', 'spam_reasons']);
        });
    }
};
