<?php

namespace Tests\Feature;

use App\Models\AiGenerationLog;
use App\Models\Invitation;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiLoveStoryCopywritingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanSeeder::class);
    }

    public function test_free_and_pro_users_cannot_generate_love_story(): void
    {
        $freeUser = User::factory()->create([
            'subscription_plan' => 'free',
            'subscription_expires_at' => null,
        ]);
        $freeInvitation = Invitation::factory()->create(['user_id' => $freeUser->id]);

        $this->actingAs($freeUser)
            ->postJson(route('invitations.love-story.generate', $freeInvitation), [
                'tone' => 'romantis_puitis',
                'language' => 'id',
                'milestones' => [
                    ['date_label' => 'Agustus 2021', 'raw_notes' => 'Bertemu di acara seminar kampus'],
                ],
            ])
            ->assertStatus(403);

        $proUser = User::factory()->create([
            'subscription_plan' => 'pro',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $proInvitation = Invitation::factory()->create(['user_id' => $proUser->id]);

        $this->actingAs($proUser)
            ->postJson(route('invitations.love-story.generate', $proInvitation), [
                'tone' => 'hangat_kasual',
                'language' => 'id',
                'milestones' => [
                    ['date_label' => 'Agustus 2021', 'raw_notes' => 'Bertemu di acara seminar kampus'],
                ],
            ])
            ->assertStatus(403);
    }

    public function test_user_cannot_generate_love_story_for_another_users_invitation(): void
    {
        $owner = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $otherBusinessUser = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $invitation = Invitation::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherBusinessUser)
            ->postJson(route('invitations.love-story.generate', $invitation), [
                'tone' => 'romantis_puitis',
                'language' => 'id',
                'milestones' => [
                    ['date_label' => '2021', 'raw_notes' => 'Pertama bertemu di perpustakaan'],
                ],
            ])
            ->assertStatus(403);
    }

    public function test_business_user_can_generate_love_story_via_gemini_api_and_logs_usage(): void
    {
        config([
            'ai.provider' => 'gemini',
            'ai.api_key' => 'test-gemini-key',
            'ai.model' => 'gemini-2.0-flash',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'stories' => [
                                            [
                                                'date' => 'Agustus 2021',
                                                'title' => 'Awal Pertemuan di Seminar Kampus',
                                                'story' => 'Pertemuan singkat di seminar kampus membawa obrolan hangat yang menjadi awal perjalanan panjang kami bersama hingga hari ini.',
                                            ],
                                        ],
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
                'usageMetadata' => [
                    'totalTokenCount' => 145,
                ],
            ], 200),
        ]);

        $businessUser = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $invitation = Invitation::factory()->create([
            'user_id' => $businessUser->id,
            'groom_name' => 'Raka Pratama',
            'bride_name' => 'Alya Kusuma',
        ]);

        $response = $this->actingAs($businessUser)
            ->postJson(route('invitations.love-story.generate', $invitation), [
                'tone' => 'romantis_puitis',
                'language' => 'id',
                'milestones' => [
                    ['date_label' => 'Agustus 2021', 'raw_notes' => 'Pertama bertemu saat seminar kampus di Jakarta'],
                ],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('stories.0.title', 'Awal Pertemuan di Seminar Kampus')
            ->assertJsonPath('remaining_quota', 9);

        $this->assertDatabaseHas('ai_generation_logs', [
            'user_id' => $businessUser->id,
            'invitation_id' => $invitation->id,
            'feature_type' => 'love_story',
            'tone' => 'romantis_puitis',
            'tokens_used' => 145,
            'status' => 'success',
        ]);
    }

    public function test_business_user_can_generate_love_story_with_local_editorial_fallback(): void
    {
        config([
            'ai.api_key' => null,
            'ai.allow_local_fallback' => true,
        ]);

        $businessUser = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $invitation = Invitation::factory()->create([
            'user_id' => $businessUser->id,
            'groom_name' => 'Raka Pratama',
            'bride_name' => 'Alya Kusuma',
        ]);

        $response = $this->actingAs($businessUser)
            ->postJson(route('invitations.love-story.generate', $invitation), [
                'tone' => 'islami_religius',
                'language' => 'id',
                'milestones' => [
                    ['date_label' => 'Juni 2022', 'raw_notes' => 'Saling mengenal melalui keluarga besar di Bandung'],
                ],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('source', 'editorial_assistant')
            ->assertJsonCount(1, 'stories');
    }

    public function test_daily_quota_limit_returns_429(): void
    {
        config(['ai.daily_limit_per_invitation' => 2]);

        $businessUser = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $invitation = Invitation::factory()->create(['user_id' => $businessUser->id]);

        AiGenerationLog::create([
            'user_id' => $businessUser->id,
            'invitation_id' => $invitation->id,
            'feature_type' => 'love_story',
            'tone' => 'romantis_puitis',
            'status' => 'success',
        ]);
        AiGenerationLog::create([
            'user_id' => $businessUser->id,
            'invitation_id' => $invitation->id,
            'feature_type' => 'love_story',
            'tone' => 'hangat_kasual',
            'status' => 'success',
        ]);

        $this->actingAs($businessUser)
            ->postJson(route('invitations.love-story.generate', $invitation), [
                'tone' => 'elegan_formal',
                'language' => 'id',
                'milestones' => [
                    ['date_label' => '2024', 'raw_notes' => 'Lamaran hangat bersama kedua keluarga'],
                ],
            ])
            ->assertStatus(429);
    }

    public function test_validation_rejects_invalid_tone_and_empty_milestones(): void
    {
        $businessUser = User::factory()->create([
            'subscription_plan' => 'business',
            'subscription_expires_at' => now()->addMonth(),
        ]);
        $invitation = Invitation::factory()->create(['user_id' => $businessUser->id]);

        $this->actingAs($businessUser)
            ->postJson(route('invitations.love-story.generate', $invitation), [
                'tone' => 'tidak_valid',
                'milestones' => [],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['tone', 'milestones']);
    }
}
