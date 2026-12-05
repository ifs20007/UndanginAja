<?php

namespace Tests\Feature;

use App\Enums\TransactionStatus;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Template;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Database\Seeders\RealisticDemoInvitationSeeder;
use Database\Seeders\TemplateSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlagshipTemplateAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanSeeder::class);
        $this->seed(TemplateSeeder::class);
        $this->seed(UserSeeder::class);
    }

    public function test_realistic_demo_seeder_and_flagship_template_render_end_to_end(): void
    {
        $this->seed(RealisticDemoInvitationSeeder::class);

        $this->assertDatabaseHas('invitations', [
            'slug' => 'raka-dan-alya',
            'is_published' => true,
        ]);

        $response = $this->get(route('public.invitation', [
            'slug' => 'raka-dan-alya',
            'to' => 'Bapak Dr. Andi Wijaya & Keluarga',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Bapak Dr. Andi Wijaya &amp; Keluarga', false);
        $response->assertSee('Raka Pratama, S.T.');
        $response->assertSee('Alya Kusuma Putri, S.Psi.');
        $response->assertSee('The Tribrata Darmawangsa');
        $response->assertSee('Kisah Cinta Kami');
        $response->assertSee('Amplop Digital');
        $response->assertSee('Simpan ke Google Calendar');
        $response->assertSee('Buka Undangan');
    }

    public function test_guest_name_query_parameter_is_sanitized_against_xss(): void
    {
        $this->seed(RealisticDemoInvitationSeeder::class);

        $response = $this->get('/undangan/raka-dan-alya?to='.urlencode('<script>alert(1)</script>Budi'));

        $response->assertStatus(200);
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('Budi');
    }

    public function test_white_label_hides_platform_branding_for_business_and_shows_for_free(): void
    {
        $flagship = Template::where('slug', 'ethereal-ivory-champagne')->firstOrFail();

        $freeUser = User::factory()->create([
            'subscription_plan' => 'free',
            'subscription_expires_at' => null,
        ]);
        $freeInvitation = Invitation::factory()->create([
            'user_id' => $freeUser->id,
            'template_id' => $flagship->id,
            'slug' => 'free-couple',
            'is_published' => true,
        ]);

        $this->get(route('public.invitation', $freeInvitation->slug))
            ->assertStatus(200)
            ->assertSee('Dibuat dengan');

        $businessUser = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addYear(),
        ]);
        $businessInvitation = Invitation::factory()->create([
            'user_id' => $businessUser->id,
            'template_id' => $flagship->id,
            'slug' => 'business-couple',
            'is_published' => true,
        ]);

        $this->get(route('public.invitation', $businessInvitation->slug))
            ->assertStatus(200)
            ->assertDontSee('Dibuat dengan');
    }

    public function test_midtrans_webhook_rejects_invalid_signature_and_handles_valid_settlement_idempotently(): void
    {
        config(['midtrans.server_key' => 'test-server-secret']);

        $user = User::factory()->create([
            'subscription_plan' => 'free',
            'subscription_expires_at' => null,
        ]);
        $proPlan = Plan::where('slug', 'pro')->firstOrFail();

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'plan_id' => $proPlan->id,
            'order_id' => 'UNDANGINAJA-'.$user->id.'-1700000000',
            'amount' => $proPlan->price,
            'status' => TransactionStatus::Pending,
        ]);

        // Invalid signature must be rejected with 403
        $this->postJson(route('payments.notification'), [
            'order_id' => $transaction->order_id,
            'status_code' => '200',
            'gross_amount' => '99000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'forged-signature',
        ])->assertStatus(403);

        // Valid signature activates subscription
        $validSignature = hash('sha512', $transaction->order_id.'200'.'99000.00'.'test-server-secret');

        $this->postJson(route('payments.notification'), [
            'order_id' => $transaction->order_id,
            'status_code' => '200',
            'gross_amount' => '99000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $validSignature,
        ])->assertStatus(200);

        $transaction->refresh();
        $user->refresh();

        $this->assertSame(TransactionStatus::Paid, $transaction->status);
        $this->assertSame('pro', $user->subscription_plan);
        $this->assertTrue($user->hasActiveSubscription());

        $firstPaidAt = $transaction->paid_at;

        // Replaying webhook must stay idempotent
        $this->postJson(route('payments.notification'), [
            'order_id' => $transaction->order_id,
            'status_code' => '200',
            'gross_amount' => '99000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $validSignature,
        ])->assertStatus(200);

        $this->assertEquals($firstPaidAt, $transaction->fresh()->paid_at);
    }

    public function test_landing_page_removes_hardcoded_fake_stats_and_shows_real_data(): void
    {
        $this->seed(RealisticDemoInvitationSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('10.000+');
        $response->assertDontSee('50.000+');
        $response->assertDontSee('99.9%');
        $response->assertDontSee('4.9 / 5');
        $response->assertDontSee('/ event');
        $response->assertSee('/ 30 hari');
        $response->assertSee('Ethereal Ivory &amp; Champagne', false);
    }

    public function test_login_and_profile_pages_use_undanginaja_editorial_design_without_laravel_logo(): void
    {
        $loginResponse = $this->get('/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('UndanginAja');
        $loginResponse->assertSee('Masuk ke Akunmu');
        $loginResponse->assertDontSee('M305.8 81.125');

        $user = User::factory()->create();
        $profileResponse = $this->actingAs($user)->get('/profile');
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee('Pengaturan Akun');
        $profileResponse->assertSee('Informasi Profil');
        $profileResponse->assertSee('Ubah Kata Sandi');
        $profileResponse->assertDontSee('M305.8 81.125');
    }

    public function test_all_catalog_themes_render_matching_visual_presets_on_public_invitations(): void
    {
        $owner = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);

        $expectations = [
            'royal-gold' => ['#1E1B18', '#C5A467'],
            'garden-party' => ['#F4F6F1', '#3F6A58'],
            'vintage-rustic' => ['#F6EFE6', '#8C6D46'],
            'clean-minimalist' => ['#FFFFFF', '#E5E1DB'],
            'modern-luxury' => ['#2A2623', '#F7F5F2'],
            'elegant-rose' => ['#FDF8F7', '#9F4A54'],
        ];

        foreach ($expectations as $slug => $tokens) {
            $template = Template::where('slug', $slug)->firstOrFail();
            $invitation = Invitation::factory()->create([
                'user_id' => $owner->id,
                'template_id' => $template->id,
                'slug' => 'uji-'.$slug,
                'groom_name' => 'Ahmad Fauzi',
                'bride_name' => 'Siti Nurhaliza',
                'is_published' => true,
            ]);

            $response = $this->get(route('public.invitation', $invitation->slug));
            $response->assertStatus(200);
            $response->assertSee('Buka Undangan');
            $response->assertSee('Ahmad Fauzi');
            $response->assertSee('Siti Nurhaliza');
            foreach ($tokens as $hex) {
                $response->assertSee($hex, false);
            }
        }
    }
}
