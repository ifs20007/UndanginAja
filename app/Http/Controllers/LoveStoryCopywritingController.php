<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateLoveStoryRequest;
use App\Models\AiGenerationLog;
use App\Models\Invitation;
use App\Services\LoveStoryCopywritingService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Throwable;

class LoveStoryCopywritingController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly LoveStoryCopywritingService $copywritingService
    ) {}

    /**
     * Generate polished love story drafts for an invitation.
     */
    public function generate(GenerateLoveStoryRequest $request, Invitation $invitation): JsonResponse
    {
        $this->authorize('update', $invitation);

        $user = $request->user();

        if (! $user || ! $user->hasFeature('love_story')) {
            return response()->json([
                'message' => 'Fitur bantu rangkai kisah cinta hanya tersedia untuk paket yang membuka fitur Kisah Cinta.',
            ], 403);
        }

        $dailyLimit = max(1, (int) config('ai.daily_limit_per_invitation', 10));
        $usedToday = AiGenerationLog::where('invitation_id', $invitation->id)
            ->where('feature_type', 'love_story')
            ->successful()
            ->today()
            ->count();

        if ($usedToday >= $dailyLimit) {
            return response()->json([
                'message' => "Batas harian perangkai cerita untuk undangan ini ({$dailyLimit} kali per hari) sudah tercapai. Kamu tetap bisa menyunting cerita secara manual.",
            ], 429);
        }

        $validated = $request->validated();
        $tone = $validated['tone'];
        $language = $validated['language'] ?? 'id';

        try {
            $result = $this->copywritingService->generate(
                groomName: $invitation->groom_name,
                brideName: $invitation->bride_name,
                tone: $tone,
                milestones: $validated['milestones'],
                language: $language
            );

            AiGenerationLog::create([
                'user_id' => $user->id,
                'invitation_id' => $invitation->id,
                'feature_type' => 'love_story',
                'tone' => $tone,
                'tokens_used' => $result['tokens_used'],
                'status' => 'success',
            ]);

            return response()->json([
                'stories' => $result['stories'],
                'source' => $result['source'],
                'remaining_quota' => max(0, $dailyLimit - ($usedToday + 1)),
                'daily_limit' => $dailyLimit,
            ]);
        } catch (Throwable $e) {
            AiGenerationLog::create([
                'user_id' => $user->id,
                'invitation_id' => $invitation->id,
                'feature_type' => 'love_story',
                'tone' => $tone,
                'tokens_used' => null,
                'status' => 'failed',
            ]);

            return response()->json([
                'message' => 'Asisten perangkai cerita sedang mengalami kendala. Kamu tetap dapat menulis atau menyunting kisah cinta secara manual.',
            ], 503);
        }
    }
}
