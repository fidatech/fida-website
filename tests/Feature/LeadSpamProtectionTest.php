<?php

namespace Tests\Feature;

use App\Mail\NewLeadNotificationMail;
use App\Models\Lead;
use App\Models\LeadBlock;
use App\Models\User;
use App\Services\LeadSpamGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LeadSpamProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
    }

    private function submit(array $overrides = []): \Illuminate\Testing\TestResponse
    {
        return $this->post('/contact/lead', $overrides + [
            'name' => 'Ahmad Karimi',
            'email' => 'ahmad@example.com',
            'phone' => '+93700111222',
            'company' => 'Karimi Trading',
            'project_type' => 'erp',
            'message' => 'We run three branches in Kabul and need one system for stock and accounts.',
            'locale' => 'en',
            'form_elapsed' => 45000,
        ]);
    }

    public function test_a_normal_enquiry_reaches_the_pipeline_and_notifies(): void
    {
        $this->submit()->assertSessionHas('lead_success');

        $lead = Lead::query()->sole();
        $this->assertSame('new', $lead->status);
        $this->assertSame('127.0.0.1', $lead->ip_address);
        Mail::assertSent(NewLeadNotificationMail::class);
    }

    public function test_a_normal_enquiry_without_javascript_is_not_treated_as_spam(): void
    {
        $this->submit(['form_elapsed' => null]);

        $this->assertSame('new', Lead::query()->sole()->status);
    }

    public function test_an_enquiry_with_a_link_and_an_email_address_is_not_spam(): void
    {
        $this->submit(['message' => 'Our current site is https://karimi.af and you can also write to ahmad@karimi.af about the ERP.']);

        $this->assertSame('new', Lead::query()->sole()->status);
    }

    public function test_seo_spam_is_caught_quietly_and_sends_no_notification(): void
    {
        $this->submit([
            'name' => 'Robert Top',
            'email' => 'robert@seo-agency.example',
            'phone' => null,
            'company' => null,
            'project_type' => 'other',
            'message' => 'Hi, I can get your website on the first page of Google with SEO and backlinks. Visit https://cheap-seo.example and www.rank.example',
        ])->assertSessionHas('lead_success');

        $lead = Lead::query()->sole();
        $this->assertSame('spam', $lead->status);
        $this->assertGreaterThanOrEqual(LeadSpamGuard::THRESHOLD, $lead->spam_score);
        $this->assertNotEmpty($lead->spam_reasons);
        Mail::assertNothingSent();
    }

    public function test_bot_speed_and_foreign_script_are_caught(): void
    {
        $this->submit(['form_elapsed' => 400, 'message' => 'Здравствуйте, предлагаем услуги по продвижению вашего сайта в поиске.']);

        $this->assertSame('spam', Lead::query()->sole()->status);
    }

    public function test_dari_and_pashto_enquiries_are_not_flagged(): void
    {
        $this->submit(['message' => 'سلام، ما برای شرکت خود یک سیستم حسابداری و گدام نیاز داریم.']);
        $this->submit(['email' => 'khan@example.com', 'phone' => '+93700999888', 'message' => 'سلام، زموږ شرکت ته د حسابدارۍ او ګدام سیسټم پکار دی.']);

        $this->assertSame(['new', 'new'], Lead::query()->pluck('status')->all());
    }

    public function test_the_honeypot_drops_the_submission_without_saving(): void
    {
        $this->submit(['website' => 'https://bot.example'])->assertSessionHas('lead_success');

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_blocked_senders_go_straight_to_spam(): void
    {
        LeadBlock::query()->create(['type' => 'email', 'value' => 'ahmad@example.com']);

        $this->submit();

        $this->assertSame('spam', Lead::query()->sole()->status);
        Mail::assertNothingSent();
    }

    public function test_the_same_message_sent_twice_is_caught(): void
    {
        $this->submit();
        $this->submit(['email' => 'other@example.com', 'phone' => '+93799000111']);

        $this->assertSame(['new', 'spam'], Lead::query()->orderBy('id')->pluck('status')->all());
    }

    public function test_pipeline_hides_spam_and_spam_folder_shows_it(): void
    {
        $admin = User::factory()->admin()->create();
        $real = $this->lead(['name' => 'Real Client']);
        $spam = $this->lead(['name' => 'Spammy Sender', 'status' => 'spam', 'spam_reasons' => ['Spam phrases: seo']]);

        $this->actingAs($admin)->get(route('admin.leads.index'))
            ->assertOk()->assertSee('Real Client')->assertDontSee('Spammy Sender')->assertSee('data-lead-open', false);

        $this->actingAs($admin)->get(route('admin.leads.index', ['status' => 'spam']))
            ->assertOk()->assertSee('Spammy Sender')->assertDontSee('Real Client')->assertSee('Empty spam (1)');
    }

    public function test_modal_detail_has_the_delete_button(): void
    {
        $admin = User::factory()->admin()->create();
        $lead = $this->lead();

        $this->actingAs($admin)->get(route('admin.leads.show', ['lead' => $lead, 'modal' => 1]))
            ->assertOk()
            ->assertDontSee('<html', false)
            ->assertSee($lead->message)
            ->assertSee('value="DELETE"', false)
            ->assertSee('>Delete</button>', false)
            ->assertSee('Spam: block sender');

        $sales = User::factory()->admin('sales')->create();
        $this->actingAs($sales)->get(route('admin.leads.show', ['lead' => $lead, 'modal' => 1]))
            ->assertOk()->assertDontSee('value="DELETE"', false)->assertDontSee('>Delete</button>', false);
    }

    public function test_delete_from_the_modal_returns_to_the_same_pipeline_view(): void
    {
        $admin = User::factory()->admin()->create();
        $lead = $this->lead();
        $back = route('admin.leads.index', ['page' => 2]);

        $this->actingAs($admin)->delete(route('admin.leads.destroy', $lead), ['back' => $back])->assertRedirect($back);
        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);

        $other = $this->lead();
        $this->actingAs($admin)->delete(route('admin.leads.destroy', $other), ['back' => 'https://evil.example'])
            ->assertRedirect(route('admin.leads.index'));
    }

    public function test_bulk_spam_and_block_then_restore(): void
    {
        $sales = User::factory()->admin('sales')->create();
        $a = $this->lead(['email' => 'a@spam.example', 'ip_address' => '203.0.113.7']);
        $b = $this->lead(['email' => 'b@spam.example', 'phone' => '+93 700 123 456']);

        $this->actingAs($sales)->post(route('admin.leads.bulk'), ['action' => 'spam_block', 'ids' => [$a->id, $b->id]])
            ->assertRedirect(route('admin.leads.index'))->assertSessionHas('success');

        $this->assertSame(['spam', 'spam'], Lead::query()->orderBy('id')->pluck('status')->all());
        $this->assertDatabaseHas('lead_blocks', ['type' => 'email', 'value' => 'a@spam.example']);
        $this->assertDatabaseHas('lead_blocks', ['type' => 'ip', 'value' => '203.0.113.7']);
        $this->assertDatabaseHas('lead_blocks', ['type' => 'phone', 'value' => '700123456']);

        $this->actingAs($sales)->post(route('admin.leads.bulk'), ['action' => 'not_spam', 'ids' => [$a->id]]);
        $this->assertSame('new', $a->fresh()->status);
        $this->assertDatabaseMissing('lead_blocks', ['value' => 'a@spam.example']);
        $this->assertDatabaseMissing('lead_blocks', ['value' => '203.0.113.7']);

        $this->actingAs($sales)->post(route('admin.leads.bulk'), ['action' => 'delete', 'ids' => [$b->id]])->assertForbidden();
    }

    public function test_bulk_delete_and_empty_spam(): void
    {
        $admin = User::factory()->admin()->create();
        $keep = $this->lead();
        $gone = $this->lead();
        $this->lead(['status' => 'spam']);
        $this->lead(['status' => 'spam']);

        $this->actingAs($admin)->post(route('admin.leads.bulk'), ['action' => 'delete', 'ids' => [$gone->id]]);
        $this->assertDatabaseMissing('leads', ['id' => $gone->id]);

        $this->actingAs($admin)->delete(route('admin.leads.empty-spam'))
            ->assertRedirect(route('admin.leads.index', ['status' => 'spam']));
        $this->assertSame([$keep->id], Lead::query()->pluck('id')->all());
    }

    public function test_unblocking_a_sender(): void
    {
        $sales = User::factory()->admin('sales')->create();
        $block = LeadBlock::query()->create(['type' => 'email', 'value' => 'x@example.com']);

        $this->actingAs($sales)->get(route('admin.leads.index', ['status' => 'spam']))->assertSee('x@example.com');
        $this->actingAs($sales)->delete(route('admin.lead-blocks.destroy', $block))->assertRedirect();
        $this->assertDatabaseCount('lead_blocks', 0);
    }

    public function test_existing_new_leads_are_rescanned_by_the_migration(): void
    {
        $spam = $this->lead(['message' => 'Boost your SEO with our backlinks. Visit https://a.example and https://b.example now.']);
        $real = $this->lead();

        $migration = require database_path('migrations/2026_12_21_000001_add_spam_protection_to_leads.php');
        $migration->down();
        $migration->up();

        $this->assertSame('spam', $spam->fresh()->status);
        $this->assertSame('new', $real->fresh()->status);
    }

    private function lead(array $overrides = []): Lead
    {
        return Lead::query()->create($overrides + [
            'name' => 'Client '.uniqid(),
            'email' => uniqid().'@example.com',
            'project_type' => 'erp',
            'message' => 'We need an ERP for our trading company with stock and accounts. '.uniqid(),
            'locale' => 'en',
            'status' => 'new',
        ]);
    }
}
