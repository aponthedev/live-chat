<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\Organization;
use App\Models\PricingPlan;

class OrganizationPlanService {
    public static function applyPlan(
        Organization $organization,
        PricingPlan $plan,
        string $planType,
        float|int $deductAmount = 0,
        bool $alwaysAddCredits = false
    ): Organization {
        if ($deductAmount > 0) {
            $organization->balance -= $deductAmount;
        }

        $shouldAddToExisting = $alwaysAddCredits || ($organization->pricing_plan_id == $plan->id && $organization->plan_expired_at > now());

        $aiCredit = ($planType === 'monthly')
            ? $plan->ai_credit_limit_monthly
            : $plan->ai_credit_limit_yearly;

        $aiAutoReplyCredit = ($planType === 'monthly')
            ? $plan->ai_auto_replay_credit_monthly
            : $plan->ai_auto_replay_credit_yearly;

        if ($shouldAddToExisting) {
            $organization->plan_expired_at = now()->parse($organization->plan_expired_at)
                ->addMonths((int) self::planMonths($planType));

            $organization->ai_credit = ($aiCredit == -1)
                ? -1
                : ($organization->ai_credit == -1 ? $aiCredit : $organization->ai_credit + $aiCredit);

            $organization->ai_auto_replay_credit = ($aiAutoReplyCredit == -1)
                ? -1  : ($organization->ai_auto_replay_credit == -1 ? $aiAutoReplyCredit : $organization->ai_auto_replay_credit + $aiAutoReplyCredit);
        } else {
            $organization->pricing_plan_id = $plan->id;
            $organization->plan_expired_at = now()->addMonths(self::planMonths($planType));
            $organization->ai_credit = $aiCredit;
            $organization->ai_auto_replay_credit = $aiAutoReplyCredit;
        }

        $organization->plan_type = $planType;
        $organization->is_suspended = Status::NO;
        $organization->save();

        return $organization;
    }

    private static function planMonths(string $planType): int {
        return $planType == Status::YEARLY ? 12 : 1;
    }
}
