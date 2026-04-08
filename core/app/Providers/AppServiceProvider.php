<?php

namespace App\Providers;

use App\Constants\Status;
use App\Lib\Searchable;
use App\Models\AdminNotification;
use App\Models\Deposit;
use App\Models\Frontend;
use App\Models\Organization;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Visitor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Builder::mixin(new Searchable);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!cache()->get('SystemInstalled')) {
            $envFilePath = base_path('.env');
            if (!file_exists($envFilePath)) {
                header('Location: install');
                exit;
            }
            $envContents = file_get_contents($envFilePath);
            if (empty($envContents)) {
                header('Location: install');
                exit;
            } else {
                cache()->put('SystemInstalled', true);
            }
        }


        $viewShare['emptyMessage'] = 'Data not found';
        view()->share($viewShare);


        view()->composer('admin.partials.sidenav', function ($view) {
            $view->with([
                'bannedUsersCount' => User::banned()->count(),
                'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
                'mobileUnverifiedUsersCount' => User::mobileUnverified()->count(),
                'pendingTicketCount' => SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count(),
                'pendingDepositsCount' => Deposit::pending()->count(),
                'mobileUnverifiedorganizationCount' => Organization::mobileUnverified()->count(),
                'emailUnverifiedorganizationCount' => Organization::emailUnverified()->count(),
                'suspendedOrganizationCount' => Organization::suspended()->count(),
                'updateAvailable' => version_compare(gs('available_version'), systemDetails()['version'], '>') ? 'v' . gs('available_version') : false,
            ]);
        });

        view()->composer('admin.partials.topnav', function ($view) {
            $view->with([
                'adminNotifications' => AdminNotification::where('is_read', Status::NO)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'adminNotificationCount' => AdminNotification::where('is_read', Status::NO)->count(),
            ]);
        });

        view()->composer('Template::partials.dashboard_header', function ($view) {
            $view->with([
                'userNotifications' => UserNotification::where('is_read', Status::NO)->where('user_id', auth()->id())->with('sender')->orderBy('id', 'desc')->take(10)->get(),
                'userNotificationCount' => UserNotification::where('is_read', Status::NO)->where('user_id', auth()->id())->count(),
            ]);
        });

        view()->composer('Template::layouts.master', function ($view) {
            $view->with([
                'liveActiveVisitors' => Visitor::where('organization_id', auth()->user()->organization_id)
                    ->where('last_activity_at', '>', now()->subMinutes(30))
                    ->whereHas('chats', fn($q) => $q->active())
                    ->selectRaw("
                    id,
                    uid,
                    last_activity_at,
                    session_started_at
                ")
                    ->get()
                    ->map(fn($v) => [
                        'id' => $v->id,
                        'uid' => $v->uid,
                        'session_started_at_number' => strtotime($v->session_started_at),
                        'last_activity_at_number' => strtotime($v->last_activity_at),
                    ])
                    ->values()
                    ->all()
            ]);
        });

        view()->composer('partials.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        if (gs('force_ssl')) {
            \URL::forceScheme('https');
        }


        Paginator::useBootstrapFive();

        // role directive
        Blade::if('role', function (...$roles) {
            $user = auth()->user();

            if (!$user)
                return false;

            $flattened = [];

            foreach ($roles as $role) {
                $parts = explode('|', $role);

                $parts = array_map('trim', $parts);

                $flattened = array_merge($flattened, $parts);
            }

            return $user->hasAnyRoleName(...$flattened);
        });

        Builder::macro('whereDatePlan', function ($limit = null, $column = 'created_at') {
            $limit = $limit ?? (myOrganization()->pricingPlan?->chat_history ?? "");
            if(!$limit) {
                return $this;
            }
            if ($limit == -1) {
                return $this;
            }
            $cutoffDate = now()->subDays($limit);
            return $this->where($column, '>=', $cutoffDate);
        });
    }
}
