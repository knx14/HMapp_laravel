<?php

namespace App\Services\Admin;

use App\Models\AppUser;
use App\Models\OrganizationCorrectionEvent;
use App\Support\OrganizationName;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OrganizationCorrectionService
{
    /**
     * 対象ユーザーの所属だけを正規化して保存する。氏名、メール、役割、Cognito は変えない。
     *
     * @param  array{ip_address?: string|null, user_agent?: string|null}  $context
     */
    public function correct(AppUser $target, AppUser $actor, string $organization, array $context): void
    {
        $current = OrganizationName::normalize($target->organization);
        if ($current === $organization) {
            throw ValidationException::withMessages([
                'organization' => 'いまの所属と同じです。',
            ]);
        }

        DB::transaction(function () use ($target, $actor, $organization, $context): void {
            $target->update(['organization' => $organization]);

            OrganizationCorrectionEvent::create([
                'app_user_id' => $target->id,
                'action' => OrganizationCorrectionEvent::ACTION_CORRECTED,
                'actor_app_user_id' => $actor->id,
                'ip_address' => $context['ip_address'] ?? null,
                'user_agent' => isset($context['user_agent']) ? mb_substr((string) $context['user_agent'], 0, 512) : null,
            ]);
        });

        Log::info('Organization correction', [
            'app_user_id' => $target->id,
            'action' => OrganizationCorrectionEvent::ACTION_CORRECTED,
            'actor_app_user_id' => $actor->id,
            'ip_address' => $context['ip_address'] ?? null,
        ]);
    }
}
