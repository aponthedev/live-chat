<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Lib\CurlRequest;
use App\Models\AdminNotification;
use App\Models\CronJob;
use App\Models\CronJobLog;
use App\Models\Organization;
use App\Models\Transaction;
use App\Models\UserNotification;
use App\Services\OrganizationPlanService;
use Carbon\Carbon;

class CronController extends Controller {
    public function cron() {
        $general            = gs();
        $general->last_cron = now();
        $general->save();

        $crons = CronJob::with('schedule');

        if (request()->alias) {
            $crons->where('alias', request()->alias);
        } else {
            $crons->where('next_run', '<', now())->where('is_running', Status::YES);
        }
        $crons = $crons->get();
        foreach ($crons as $cron) {
            $cronLog              = new CronJobLog();
            $cronLog->cron_job_id = $cron->id;
            $cronLog->start_at    = now();
            if ($cron->is_default) {
                $controller = new $cron->action[0];
                try {
                    $method = $cron->action[1];
                    $controller->$method();
                } catch (\Exception $e) {
                    $cronLog->error = $e->getMessage();
                }
            } else {
                try {
                    CurlRequest::curlContent($cron->url);
                } catch (\Exception $e) {
                    $cronLog->error = $e->getMessage();
                }
            }
            $cron->last_run = now();
            $cron->next_run = now()->addSeconds((int) $cron->schedule->interval);
            $cron->save();

            $cronLog->end_at = $cron->last_run;

            $startTime         = Carbon::parse($cronLog->start_at);
            $endTime           = Carbon::parse($cronLog->end_at);
            $diffInSeconds     = $startTime->diffInSeconds($endTime);
            $cronLog->duration = $diffInSeconds;
            $cronLog->save();
        }
        if (request()->target == 'all') {
            $notify[] = ['success', 'Cron executed successfully'];
            return back()->withNotify($notify);
        }
        if (request()->alias) {
            $notify[] = ['success', keyToTitle(request()->alias) . ' executed successfully'];
            return back()->withNotify($notify);
        }
    }

    public function renew_plan() {
        $organizations = Organization::with('pricingPlan')->active()
            ->where(function ($query) {
                $query->whereDate('plan_expired_at', '<', today())
                ->orWhereDate('plan_expired_at', Carbon::tomorrow());
            })
            ->where('pricing_plan_id', '!=', 0)
            ->where('auto_subscribe', Status::YES)
            ->orderBy('last_cron', 'asc')
            ->limit(100)
            ->get();

        foreach ($organizations as $organization) {
            $pricingPlan = $organization?->pricingPlan;
            if(!$pricingPlan) {
                continue;
            }

            $totalAmount = ($organization->plan_type == Status::YEARLY) ? $pricingPlan->yearly_price : $pricingPlan->monthly_price;

            if ($organization->balance >= $totalAmount) {
                OrganizationPlanService::applyPlan($organization, $pricingPlan, $organization->plan_type, $totalAmount, true);
                $organization->last_cron             = now();
                $organization->save();

                $this->storeTransaction($totalAmount, $organization);

                notify($organization->organizer, 'PLAN_RENEW', [
                    'amount'          => showAmount($totalAmount, currencyFormat: false),
                    'plan_name'       => $pricingPlan->name,
                    'plan_type'       => $organization->plan_type,
                    'plan_expired_at' => $organization->plan_expired_at,
                ]);
            } else {
                $organization->last_cron = now();
                $organization->save();

                notify($organization->organizer, 'PLAN_RENEW_FAIL', [
                    'plan_expired_at' => $organization->plan_expired_at,
                ]);

                $userNotification            = new UserNotification();
                $userNotification->user_id   = $organization->user_id;
                $userNotification->sender_id = 0;
                $userNotification->title     = 'Plan renew fail';
                $userNotification->click_url = urlPath('pricing');
                $userNotification->save();
            }
        }
    }

    public function organization_suspend() {
        $organizations = Organization::active()
            ->whereDate('plan_expired_at', '<', today())
            ->where('pricing_plan_id', '!=', 0)
            ->orderBy('last_cron', 'asc')
            ->limit(100)
            ->get();

        foreach ($organizations as $organization) {
            $organization->is_suspended = Status::YES;
            $organization->last_cron    = now();
            $organization->save();

            notify($organization->organizer, 'ORGANIZATION_SUSPENDED', [
                'plan_expired_at' => $organization->plan_expired_at,
            ]);
        }
    }

    public function renew_followup() {
        $expireDate    = Carbon::today()->addDays(3);
        $organizations = Organization::active()
            ->where('auto_subscribe', Status::NO)
            ->whereDate('plan_expired_at', $expireDate)
            ->where('pricing_plan_id', '!=', 0)
            ->orderBy('last_cron', 'asc')
            ->limit(100)
            ->get();

        foreach ($organizations as $organization) {
            $organization->last_cron = now();
            $organization->save();

            notify($organization->organizer, 'RENEW_FOLLOWUP', [
                'plan_expired_at' => $organization->plan_expired_at,
            ]);

            $userNotification            = new UserNotification();
            $userNotification->user_id   = $organization->user_id;
            $userNotification->sender_id = 0;
            $userNotification->title     = 'Renew your subscription plan within 3 days to avoid interruption!';
            $userNotification->click_url = urlPath('pricing');
            $userNotification->save();
        }
    }

    private function storeTransaction($amount, $organization) {
        $transaction                  = new Transaction();
        $transaction->user_id         = $organization->user_id;
        $transaction->organization_id = $organization->id;
        $transaction->amount          = $amount;
        $transaction->post_balance    = $organization->balance;
        $transaction->charge          = 0;
        $transaction->trx_type        = '-';
        $transaction->details         = 'Plan Renew';
        $transaction->trx             = getTrx();
        $transaction->remark          = 'plan_renew';
        $transaction->save();

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = $organization->user_id;
        $adminNotification->title     = 'Plan renew';
        $adminNotification->click_url = urlPath('admin.organization.detail', $organization->id);
        $adminNotification->save();

        $userNotification            = new UserNotification();
        $userNotification->user_id   = $organization->user_id;
        $userNotification->sender_id = 0;
        $userNotification->title     = 'Plan renew successfully';
        $userNotification->click_url = "#";
        $userNotification->save();
    }
}
