<?php

namespace App\Http\Controllers\Widget;

use App\Models\Chat;
use App\Models\Visitor;
use App\Constants\Status;
use App\Models\Organization;
use App\Models\ChatConversation;
use App\Http\Controllers\Controller;
use App\Models\User;

class WidgetController extends Controller
{
    public function home()
    {
        $pageTitle = 'Home';
        $setUid = false;
        $unseenMessageCount = 0;
        $activeAgentCount = 0;
        $organization = null;
        $visitor = getVisitor();

        [$status, $type, $message] = checkWidgetAccess();

        if ($status != "disabled") {
            if (!$visitor) {
                $visitor = $this->storeVisitor();
                $setUid = true;
            }
            $visitor->status = Status::YES;
            $visitor->last_activity_at = now();
            $visitor->save();

            $organization = Organization::find($visitor->organization_id);
            // inactive old chat
            Chat::where('visitor_id', $visitor->id)
                ->where('organization_id', $visitor->organization_id)
                ->where('id', '!=', request()->chatId)
                ->where('status', Status::YES)->update(['status' => Status::NO, 'updated_at' => now()]);

            $unseenMessageCount = ChatConversation::where('chat_id', request()->chatId)
                ->where('organization_id', $visitor->organization_id)
                ->whereDatePlan($organization?->pricingPlan?->chat_history ?? "")
                ->visitor()
                ->unseen()
                ->count();

            $activeAgentCount = 1;
            if($organization->widget_show_type == Status::ONLINE) {
                $activeAgentCount = User::where('organization_id', $visitor->organization_id)
                    ->where('online_status', Status::YES)
                    ->count();
            }
        }

        return view('Template::widget.master', compact('pageTitle', 'visitor', 'setUid', 'unseenMessageCount', 'activeAgentCount', 'status', 'type', 'message', 'organization'));
    }

    private function storeVisitor()
    {
        $apiKey = request()->apiKey;
        $host = request()->host;
        $organization = Organization::where('api_key', $apiKey)->where('domain', $host)->first();

        $info = json_decode(json_encode(getIpInfo()), true);
        $userAgent = osBrowser();

        $visitor = new Visitor();
        $visitor->organization_id = $organization->id;
        $visitor->longitude = isset($info['long']) ? implode(',', $info['long']) : '';
        $visitor->latitude = isset($info['lat']) ? implode(',', $info['lat']) : '';
        $visitor->region = isset($info['area']) ? implode(',', $info['area']) : '';
        $visitor->city = isset($info['city']) ? implode(',', $info['city']) : '';
        $visitor->country_code = isset($info['code']) ? implode(',', $info['code']) : 'US';
        $visitor->country = isset($info['country']) ? implode(',', $info['country']) : '';
        $visitor->uid = getUid(prefix: strtoupper($organization->name[0]));
        $visitor->visitor_ip = getRealIP();
        $visitor->browser = isset($userAgent['browser']) ? $userAgent['browser'] : '';
        $visitor->os = isset($userAgent['os_platform']) ? $userAgent['os_platform'] : '';
        $visitor->save();

        return $visitor;
    }
}
