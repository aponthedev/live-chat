<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\GoogleAuthenticator;
use App\Models\Chat;
use App\Models\ChatConversation;
use App\Models\DeviceToken;
use App\Models\Transaction;
use App\Models\UserNotification;
use App\Models\Visitor;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function home()
    {
        $pageTitle = 'Dashboard';
        $organizationId = organizationId();
        $todayVisitorCount = Chat::where('organization_id', $organizationId)
            ->distinct('visitor_id')
            ->whereDate('created_at', today())
            ->count();
        $todayChatCount = Chat::where('organization_id', $organizationId)
            ->whereDate('created_at', today())
            ->count();
        $last7DaysVisitorCount = Chat::where('organization_id', $organizationId)
            ->where('created_at', '>=', now()->subDays(7))
            ->distinct('visitor_id')
            ->count();

        $prev7DaysVisitorCount = Chat::where('organization_id', $organizationId)
            ->where('created_at', '>=', now()->subDays(14))
            ->where('created_at', '<', now()->subDays(7))
            ->distinct('visitor_id')
            ->count();

        $last7DaysChatCount = Chat::where('organization_id', $organizationId)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        $prev7DaysChatCount = Chat::where('organization_id', $organizationId)
            ->where('created_at', '>=', now()->subDays(14))
            ->where('created_at', '<', now()->subDays(7))
            ->count();

        $visitorChange = $last7DaysVisitorCount - $prev7DaysVisitorCount;
        $chatChange = $last7DaysChatCount - $prev7DaysChatCount;

        $visitorPercentageChange = $prev7DaysVisitorCount ? (($last7DaysVisitorCount - $prev7DaysVisitorCount) / $prev7DaysVisitorCount) * 100 : 100;
        $chatPercentageChange = $prev7DaysChatCount ? (($last7DaysChatCount - $prev7DaysChatCount) / $prev7DaysChatCount) * 100 : 100;

        $organization = myorganization();
        $plan = $organization->pricingPlan ?? NULL;
        $chats = Chat::with([
            'conversations' => function ($query) {
                $query->visitor();
            },
            'chatUsers'
        ])
            ->where('organization_id', $organizationId)
            ->whereDatePlan()
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();
        $date =  lastNDays(days: 6);
        $defaultDateRange = $date['defaultDateRange'];

        return view('Template::user.dashboard', compact('pageTitle', 'todayVisitorCount', 'todayChatCount', 'chatChange', 'visitorChange', 'visitorPercentageChange', 'chatPercentageChange', 'plan', 'organization', 'chats', 'defaultDateRange'));
    }

    public function analytics()
    {
        $pageTitle = 'Analytics';
        $date =  lastNDays(days: 14);
        $defaultDateRange = $date['defaultDateRange'];
        $visitorCountry = $this->visitorsByCountry();
        $visitorOs = $this->visitorsByOs();

        return view('Template::user.analytics', compact('pageTitle', 'defaultDateRange', 'visitorCountry', 'visitorOs'));
    }

    public function depositHistory(Request $request)
    {
        $pageTitle = 'Deposit History';
        $deposits = auth()->user()->deposits()->searchable(['trx'])->with(['gateway'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view('Template::user.deposit_history', compact('pageTitle', 'deposits'));
    }

    public function show2faForm()
    {
        $ga = new GoogleAuthenticator();
        $user = auth()->user();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($user->username . '@' . gs('site_name'), $secret);
        $pageTitle = '2FA Security';
        return view('Template::user.twofactor', compact('pageTitle', 'secret', 'qrCodeUrl'));
    }

    public function create2fa(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'key' => 'required',
            'code' => 'required',
        ]);
        $response = verifyG2fa($user, $request->code, $request->key);
        if ($response) {
            $user->tsc = $request->key;
            $user->ts = Status::ENABLE;
            $user->save();
            $notify[] = ['success', 'Two factor authenticator activated successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong verification code'];
            return back()->withNotify($notify);
        }
    }

    public function disable2fa(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $user = auth()->user();
        $response = verifyG2fa($user, $request->code);
        if ($response) {
            $user->tsc = null;
            $user->ts = Status::DISABLE;
            $user->save();
            $notify[] = ['success', 'Two factor authenticator deactivated successfully'];
        } else {
            $notify[] = ['error', 'Wrong verification code'];
        }
        return back()->withNotify($notify);
    }

    public function transactions()
    {
        $pageTitle = 'Transactions';
        $remarks = Transaction::distinct('remark')->orderBy('remark')->get('remark');

        $transactions = Transaction::where('user_id', auth()->id())->searchable(['trx'])->filter(['trx_type', 'remark'])->orderBy('id', 'desc')->paginate(getPaginate());

        return view('Template::user.transactions', compact('pageTitle', 'transactions', 'remarks'));
    }

    public function userData()
    {
        $user = auth()->user();

        if ($user->profile_complete == Status::YES) {
            return to_route('user.home');
        }

        $pageTitle = 'User Data';
        $info = json_decode(json_encode(getIpInfo()), true);
        $mobileCode = isset($info['code']) ? implode(',', $info['code']) : '';
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));

        return view('Template::user.user_data', compact('pageTitle', 'user', 'countries', 'mobileCode'));
    }

    public function userDataSubmit(Request $request)
    {

        $user = auth()->user();

        if ($user->profile_complete == Status::YES) {
            return to_route('user.home');
        }

        $countryData = (array) json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryCodes = implode(',', array_keys($countryData));
        $mobileCodes = implode(',', array_column($countryData, 'dial_code'));
        $countries = implode(',', array_column($countryData, 'country'));

        $request->validate([
            'country_code' => 'required|in:' . $countryCodes,
            'country' => 'required|in:' . $countries,
            'mobile_code' => 'required|in:' . $mobileCodes,
            'username' => 'required|unique:users|min:6',
            'mobile' => ['required', 'regex:/^([0-9]*)$/', Rule::unique('users')->where('dial_code', $request->mobile_code)],
        ]);


        if (preg_match("/[^a-z0-9_]/", trim($request->username))) {
            $notify[] = ['info', 'Username can contain only small letters, numbers and underscore.'];
            $notify[] = ['error', 'No special character, space or capital letters in username.'];
            return back()->withNotify($notify)->withInput($request->all());
        }

        $user->country_code = $request->country_code;
        $user->mobile = $request->mobile;
        $user->username = $request->username;


        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->zip = $request->zip;
        $user->country_name = isset($request->country) ? $request->country : '';
        $user->dial_code = $request->mobile_code;

        $user->profile_complete = Status::YES;
        $user->save();
        updateUserOnline();

        return to_route('user.home');
    }


    public function addDeviceToken(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()->all()];
        }

        $deviceToken = DeviceToken::where('token', $request->token)->first();

        if ($deviceToken) {
            return ['success' => true, 'message' => 'Already exists'];
        }

        $deviceToken = new DeviceToken();
        $deviceToken->user_id = auth()->user()->id;
        $deviceToken->token = $request->token;
        $deviceToken->is_app = Status::NO;
        $deviceToken->save();

        return ['success' => true, 'message' => 'Token saved successfully'];
    }

    public function downloadAttachment($fileHash)
    {
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $title = slug(gs('site_name')) . '- attachments.' . $extension;
        try {
            $mimetype = mime_content_type($filePath);
        } catch (\Exception $e) {
            $notify[] = ['error', 'File does not exists'];
            return back()->withNotify($notify);
        }
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function notifications()
    {
        $notifications = UserNotification::where('user_id', auth()->id())->orderBy('id', 'desc')->with('sender')->paginate(getPaginate());
        $hasUnread = UserNotification::where('user_id', auth()->id())->where('is_read', Status::NO)->exists();
        $hasNotification = UserNotification::where('user_id', auth()->id())->exists();
        $pageTitle = 'Notifications';
        return view('Template::user.notifications', compact('pageTitle', 'notifications', 'hasUnread', 'hasNotification'));
    }

    public function notificationRead($id)
    {
        $notification = UserNotification::where('user_id', auth()->id())->findOrFail($id);
        $notification->is_read = Status::YES;
        $notification->save();
        $url = $notification->click_url;
        if ($url == '#') {
            $url = url()->previous();
        }
        return redirect($url);
    }

    public function readAllNotification()
    {
        UserNotification::where('user_id', auth()->id())->where('is_read', Status::NO)->update([
            'is_read' => Status::YES,
        ]);

        $notify[] = ['success', 'Notifications read successfully'];
        return back()->withNotify($notify);
    }

    public function deleteAllNotification()
    {
        UserNotification::where('user_id', auth()->id())->delete();

        $notify[] = ['success', 'All notifications deleted successfully'];
        return back()->withNotify($notify);
    }

    public function deleteSingleNotification($id)
    {
        UserNotification::where('user_id', auth()->id())->where('id', $id)->delete();

        $notify[] = ['success', 'Notification deleted successfully'];
        return back()->withNotify($notify);
    }

    public function statusChange(Request $request)
    {
        $user = auth()->user();
        $user->online_status = $user->online_status ? Status::DISABLE : Status::ENABLE;
        $user->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'online_status' => $user->online_status,
                'message' => 'Status changed successfully',
            ]);
        }

        $notify[] = ['success', 'Status changed successfully'];
        return back()->withNotify($notify);
    }

    public function visitorSeriesData(Request $request)
    {
        $organization = myOrganization();
        [$startDate, $endDate] = $this->parseRangeOrMonth($request->input('date'));

        $visitorData = Chat::where('organization_id', $organization->id)
            ->whereDatePlan()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(DISTINCT visitor_id) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'date');

        $labels = [];
        $values = [];

        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            $formattedDate = $date->format('d M Y');
            $dateKey = $date->format('Y-m-d');

            $labels[] = $formattedDate;
            $values[] = $visitorData[$dateKey] ?? 0; // 0 if no visitors that day
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    public function avgChatDurationSeriesData(Request $request)
    {
        $organization = myOrganization();
        [$startDate, $endDate] = $this->parseRangeOrMonth($request->input('date'));

        $useMonthly = $startDate->diffInMonths($endDate) > 3;
        $bucketColumn = 'created_at';
        $bucketExpression = $useMonthly
            ? "DATE_FORMAT({$bucketColumn}, '%Y-%m')"
            : "DATE({$bucketColumn})";

        $rows = ChatConversation::query()
            ->where('organization_id', $organization->id)
            ->whereDatePlan()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupByRaw("chat_id, {$bucketExpression}")
            ->selectRaw("{$bucketExpression} as bucket")
            ->selectRaw('TIMESTAMPDIFF(SECOND, MIN(created_at), MAX(created_at)) as duration')
            ->get();

        $durationsByBucket = $rows->groupBy('bucket');
        $labels = [];
        $shortest = [];
        $average = [];
        $longest = [];

        if ($useMonthly) {
            $periodStart = $startDate->copy()->startOfMonth();
            $periodEnd = $endDate->copy()->startOfMonth();
            $period = CarbonPeriod::create($periodStart, '1 month', $periodEnd);
        } else {
            $period = CarbonPeriod::create($startDate, $endDate);
        }

        foreach ($period as $date) {
            if ($useMonthly) {
                $labels[] = $date->format('M Y');
                $bucketKey = $date->format('Y-m');
            } else {
                $labels[] = $date->format('d M Y');
                $bucketKey = $date->format('Y-m-d');
            }

            $durations = collect($durationsByBucket[$bucketKey] ?? [])
                ->pluck('duration')
                ->map(fn($value) => max((int) $value, 0))
                ->values();

            if ($durations->isEmpty()) {
                $shortest[] = 0;
                $average[] = 0;
                $longest[] = 0;
                continue;
            }

            $shortest[] = (int) $durations->min();
            $average[] = (int) round($durations->avg());
            $longest[] = (int) $durations->max();
        }

        return response()->json([
            'labels' => $labels,
            'shortest' => $shortest,
            'average' => $average,
            'longest' => $longest,
        ]);
    }

    public function chatVolumeSeriesData(Request $request)
    {
        $organization = myOrganization();
        [$startDate, $endDate] = $this->parseRangeOrMonth($request->input('date'));

        $useMonthly = $startDate->diffInMonths($endDate) > 3;
        $bucketColumn = 'created_at';
        $bucketExpression = $useMonthly
            ? "DATE_FORMAT({$bucketColumn}, '%Y-%m')"
            : "DATE({$bucketColumn})";

        $chatData = Chat::where('organization_id', $organization->id)
            ->whereDatePlan()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("{$bucketExpression} as bucket")
            ->selectRaw('COUNT(*) as total')
            ->groupByRaw("{$bucketExpression}")
            ->pluck('total', 'bucket');

        $labels = [];
        $values = [];

        if ($useMonthly) {
            $periodStart = $startDate->copy()->startOfMonth();
            $periodEnd = $endDate->copy()->startOfMonth();
            $period = CarbonPeriod::create($periodStart, '1 month', $periodEnd);
        } else {
            $period = CarbonPeriod::create($startDate, $endDate);
        }

        foreach ($period as $date) {
            if ($useMonthly) {
                $labels[] = $date->format('M Y');
                $bucketKey = $date->format('Y-m');
            } else {
                $labels[] = $date->format('d M Y');
                $bucketKey = $date->format('Y-m-d');
            }
            $values[] = (int) ($chatData[$bucketKey] ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    public function firstResponseSeriesData(Request $request)
    {
        $organization = myOrganization();
        [$startDate, $endDate] = $this->parseRangeOrMonth($request->input('date'));

        $useMonthly = $startDate->diffInMonths($endDate) > 3;

        $rows = ChatConversation::query()
            ->where('organization_id', $organization->id)
            ->whereDatePlan()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('chat_id')
            ->selectRaw('chat_id')
            ->selectRaw("MIN(IF(send_by = 'visitor' AND message IS NOT NULL AND message != '', created_at, NULL)) as first_visitor")
            ->selectRaw("MIN(IF(send_by IN ('admin','system'), created_at, NULL)) as first_reply")
            ->get();

        $bucketStats = [];

        foreach ($rows as $row) {
            if (!$row->first_visitor || !$row->first_reply) {
                continue;
            }

            $visitorAt = Carbon::parse($row->first_visitor);
            $replyAt = Carbon::parse($row->first_reply);

            if ($replyAt->lt($visitorAt)) {
                continue;
            }

            $bucketKey = $useMonthly ? $visitorAt->format('Y-m') : $visitorAt->format('Y-m-d');
            $responseSeconds = $visitorAt->diffInSeconds($replyAt);

            if (!isset($bucketStats[$bucketKey])) {
                $bucketStats[$bucketKey] = [];
            }
            $bucketStats[$bucketKey][] = $responseSeconds;
        }

        $labels = [];
        $shortest = [];
        $average = [];
        $longest = [];

        if ($useMonthly) {
            $periodStart = $startDate->copy()->startOfMonth();
            $periodEnd = $endDate->copy()->startOfMonth();
            $period = CarbonPeriod::create($periodStart, '1 month', $periodEnd);
        } else {
            $period = CarbonPeriod::create($startDate, $endDate);
        }

        foreach ($period as $date) {
            if ($useMonthly) {
                $labels[] = $date->format('M Y');
                $bucketKey = $date->format('Y-m');
            } else {
                $labels[] = $date->format('d M Y');
                $bucketKey = $date->format('Y-m-d');
            }

            $durations = collect($bucketStats[$bucketKey] ?? []);
            if ($durations->isEmpty()) {
                $shortest[] = 0;
                $average[] = 0;
                $longest[] = 0;
                continue;
            }

            $shortest[] = (int) $durations->min();
            $average[] = (int) round($durations->avg());
            $longest[] = (int) $durations->max();
        }

        return response()->json([
            'labels' => $labels,
            'shortest' => $shortest,
            'average' => $average,
            'longest' => $longest,
        ]);
    }

    public function missedChatSeriesData(Request $request)
    {
        $organization = myOrganization();
        [$startDate, $endDate] = $this->parseRangeOrMonth($request->input('date'));

        $useMonthly = $startDate->diffInMonths($endDate) > 3;
        $bucketColumn = 'created_at';
        $bucketExpression = $useMonthly
            ? "DATE_FORMAT({$bucketColumn}, '%Y-%m')"
            : "DATE({$bucketColumn})";

        $missedData = ChatConversation::query()
            ->where('organization_id', $organization->id)
            ->whereDatePlan()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('send_by', 'visitor')
            ->whereNotNull('message')
            ->where('message', '!=', '')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('chat_conversations as later_visitor')
                    ->whereColumn('later_visitor.chat_id', 'chat_conversations.chat_id')
                    ->whereColumn('later_visitor.organization_id', 'chat_conversations.organization_id')
                    ->where('later_visitor.send_by', 'visitor')
                    ->whereNotNull('later_visitor.message')
                    ->where('later_visitor.message', '!=', '')
                    ->whereColumn('later_visitor.created_at', '>', 'chat_conversations.created_at');
            })
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('chat_conversations as replies')
                    ->whereColumn('replies.chat_id', 'chat_conversations.chat_id')
                    ->whereColumn('replies.organization_id', 'chat_conversations.organization_id')
                    ->whereIn('replies.send_by', ['admin', 'system'])
                    ->whereColumn('replies.created_at', '>', 'chat_conversations.created_at');
            })
            ->selectRaw("{$bucketExpression} as bucket")
            ->selectRaw('COUNT(DISTINCT chat_id) as total')
            ->groupByRaw("{$bucketExpression}")
            ->pluck('total', 'bucket');

        $labels = [];
        $values = [];

        if ($useMonthly) {
            $periodStart = $startDate->copy()->startOfMonth();
            $periodEnd = $endDate->copy()->startOfMonth();
            $period = CarbonPeriod::create($periodStart, '1 month', $periodEnd);
        } else {
            $period = CarbonPeriod::create($startDate, $endDate);
        }

        foreach ($period as $date) {
            if ($useMonthly) {
                $labels[] = $date->format('M Y');
                $bucketKey = $date->format('Y-m');
            } else {
                $labels[] = $date->format('d M Y');
                $bucketKey = $date->format('Y-m-d');
            }

            $values[] = (int) ($missedData[$bucketKey] ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    private function parseRangeOrMonth($range)
    {
        if ($range && str_contains($range, '-')) {
            try {
                [$start, $end] = array_map('trim', explode('-', $range, 2));
                return [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()];
            } catch (\Throwable $e) {
            }
        }
        return [now()->startOfWeek(), now()->endOfWeek()];
    }

    private function visitorsByCountry()
    {
        $organization = myOrganization();

        $visitorData = Visitor::where('organization_id', $organization->id)
            ->selectRaw('country, COUNT(*) as total')
            ->groupBy('country')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'country');

        return [
            'labels' => $visitorData->keys()->toArray(),
            'values' => $visitorData->values()->toArray(),
        ];
    }

    private function visitorsByOs()
    {
        $organization = myOrganization();

        $visitorData = Visitor::where('organization_id', $organization->id)
            ->selectRaw('os, COUNT(*) as total')
            ->groupBy('os')
            ->orderByDesc('total')
            ->get();

        $chartData = $visitorData->map(function ($item) {
            return [
                'value' => (int) $item->total,
                'name'  => $item->os ? $item->os : 'Unknown',
            ];
        });

        return $chartData->toArray();
    }
}
