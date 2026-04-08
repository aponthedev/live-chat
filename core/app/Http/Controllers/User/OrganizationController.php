<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationInfo;
use App\Models\PricingPlan;
use App\Models\Transaction;
use App\Rules\FileTypeValidate;
use App\Services\OrganizationPlanService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller {
    public function step($step) {
        [$stepName, $pageTitle] = $this->getStepInfo($step);

        $organization = myOrganization();

        return view('Template::user.organization.step_' . $stepName, compact('pageTitle', 'step', 'stepName', 'organization'));
    }

    private function getStepInfo($step) {
        switch ($step) {
        case 1:
            return ['one', 'Organization Information'];
        case 2:
            return ['two', 'Widget Setup '];
        case 3:
            return ['three', 'Widget Information '];
        case 4:
            return ['four', 'Organization Setup Complete'];
        default:
            return ['one', 'Organization Information'];
        }
    }

    public function stepStore(Request $request, $step) {
        $this->checkValidation($step, $request);

        $organization = myOrganization();

        if ($step == 1) {
            return $this->updateStepOne($organization, $request);
        } elseif ($step == 2) {
            return $this->updateStepTwo($organization, $request);
        } elseif ($step == 3) {
            return $this->updateStepThree($organization, $request);
        } elseif ($step == 4) {
            return $this->updateStepFour($organization, $request);
        }
    }

    private function checkValidation($step, $request) {
        switch ($step) {
        case 1:
            return $request->validate([
                'website_address'      => 'required|url',
                'organization_name'    => 'required|string|max:255',
                'organization_address' => 'required|string|max:255',
                'auto_subscribe'       => 'required|in:' . Status::ENABLE . ',' . Status::DISABLE,
            ]);
        case 2:
            return $request->validate([
                'logo'             => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
                'background_color' => 'nullable|string|max:40',
                'text_color'       => 'nullable|string|max:40',
                'welcome_message'  => 'nullable|string|max:255',
            ]);
        default:
            return true;
        }
    }

    private function updateStepOne($organization, $request) {
        $user = auth()->user();

        if (!$organization) {
            $organization          = new Organization();
            $organization->user_id = $user->id;
        }

        $domain   = preg_replace('#^(https?://)?(www\.)?|/#', '', $request->website_address);
        $isExists = Organization::where('id', "!=", $organization->id ?? 0)
            ->where('domain', $domain)
            ->exists();

        if ($isExists) {
            $notify[] = ['error', 'The website address is already taken. Please choose a different one.'];
            return back()->withNotify($notify);
        }

        $organization->name             = $request->organization_name;
        $organization->address          = $request->organization_address;
        $organization->auto_subscribe   = $request->auto_subscribe;
        $organization->api_key          = getUid(100, 'Organization', 'api_key', 'string');
        $organization->domain           = $domain;
        $organization->step             = 1;
        $organization->widget_status    = Status::DISABLE;
        $organization->widget_show_type = Status::ALL_TIME;
        $organization->widget_style     = [
            'type'         => Status::CIRCLE,
            'position'     => Status::BOTTOM_RIGHT,
            'home_heading' => null,
            'home_message' => null,
        ];
        $organization->save();

        $user->organization_id = $organization->id;
        $user->save();

        $notify[] = ['success', 'Organization Information setup successfully'];
        return redirect()->route('user.organization.step', 2)->withNotify($notify);
    }

    private function updateStepTwo($organization, $request) {
        if ($request->hasFile('logo')) {
            try {
                $organization->logo = fileUploader($request->logo, getFilePath('organization'), getFileSize('organization'), $organization->logo);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload logo'];
                return back()->withNotify($notify);
            }
        }

        $widgetStyle                     = (array) ($organization->widget_style ?? []);
        $widgetStyle['background_color'] = $request->background_color;
        $widgetStyle['text_color']       = $request->text_color;
        $organization->widget_style      = $widgetStyle;
        $organization->welcome_message   = $request->welcome_message;
        $organization->welcome_message_status   = $request->welcome_message? Status::YES : Status::NO;
        $organization->step              = 2;
        $organization->save();

        $notify[] = ['success', 'Widget setup successfully'];
        return redirect()->route('user.organization.step', 3)->withNotify($notify);
    }

    private function updateStepThree($organization) {
        $organization->step = 3;
        $organization->save();

        $notify[] = ['success', 'Widget setup successfully'];
        return redirect()->route('user.organization.step', 4)->withNotify($notify);
    }

    private function updateStepFour($organization) {
        $organization->step = 4;
        $organization->save();

        $notify[] = ['success', 'Organization setup completed successfully'];
        return redirect()->route('pricing')->withNotify($notify);
    }

    public function organizationSetting() {
        $pageTitle    = 'Organization Setting';
        $organization = myOrganization();
        return view('Template::user.organization.setting', compact('pageTitle', 'organization'));
    }

    public function organizationUpdate(Request $request) {
        $request->validate([
            'organization_name'    => 'required|string|max:255',
            'website_address'      => 'required|url',
            'organization_address' => 'required|string|max:255',
            'auto_subscribe'       => 'required|in:' . Status::ENABLE . ',' . Status::DISABLE,
            'logo'                 => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        $organization = myOrganization();

        $domain   = preg_replace('#^(https?://)?(www\.)?|/#', '', $request->website_address);
        $isExists = Organization::where('id', "!=", $organization->id)
            ->where('domain', $domain)
            ->exists();

        if ($isExists) {
            $notify[] = ['error', 'The website address is already taken. Please choose a different one.'];
            return back()->withNotify($notify);
        }

        $organization->name           = $request->organization_name;
        $organization->address        = $request->organization_address;
        $organization->auto_subscribe = $request->auto_subscribe;
        $organization->domain         = preg_replace('#^(https?://)?(www\.)?|/#', '', $request->website_address);
        if ($request->hasFile('logo')) {
            try {
                $organization->logo = fileUploader($request->logo, getFilePath('organization'), getFileSize('organization'), $organization->logo);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload logo'];
                return back()->withNotify($notify);
            }
        }
        $organization->save();

        $notify[] = ['success', 'Organization updated successfully'];
        return back()->withNotify($notify);
    }

    public function widgetSetting() {
        $pageTitle    = 'Widget Setting';
        $organization = myOrganization();
        return view('Template::user.organization.widget_setting', compact('pageTitle', 'organization'));
    }

    public function widgetUpdate(Request $request) {
        $barHorizontal = 'bar_horizontal';
        $barVertical   = 'bar_vertical';

        $request->validate([
            'background_color'       => 'nullable|string|max:40',
            'text_color'             => 'nullable|string|max:40',
            'welcome_message'        => 'nullable|string|max:255',
            'widget_status'          => 'required|in:' . Status::YES . ',' . Status::NO,
            'welcome_message_status' => 'required|in:' . Status::YES . ',' . Status::NO,
            'ai_auto_replay'         => 'required|in:' . Status::YES . ',' . Status::NO,
            'widget_show_type'       => 'required|in:' . Status::ONLINE . ',' . Status::ALL_TIME,
            'widget_icon'            => 'required|in:' . Status::CIRCLE . ',' . Status::BAR . ',' . $barHorizontal . ',' . $barVertical . ',' . Status::IMAGE,
            'widget_position'        => 'required|in:' . Status::BOTTOM_LEFT . ',' . Status::BOTTOM_RIGHT . ',' . Status::BOTTOM_CENTER . ',' . Status::CENTER_LEFT . ',' . Status::CENTER_RIGHT . ',' . Status::CENTER,
            'bar_icon_text'          => 'nullable|string|max:60',
            'image_heading'          => 'nullable|required_if:widget_icon,' . Status::IMAGE . '|string|max:60',
            'image_subheading'       => 'nullable|required_if:widget_icon,' . Status::IMAGE . '|string|max:120',
            'home_heading'           => 'nullable|string|max:120',
            'home_message'           => 'nullable|string|max:500',
            'widget_image'           => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'home_user_image'        => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        $organization = myOrganization();

        if (!$organization->pricing_plan_id && $request->widget_status == Status::YES) {
            $notify[] = ['error', 'Please subscribe to a plan to enable this widget'];
            return back()->withNotify($notify);
        }

        if (!$organization->pricing_plan_id && $request->welcome_message_status == Status::YES) {
            $notify[] = ['error', 'Please subscribe to a plan to enable welcome message'];
            return back()->withNotify($notify);
        }

        if (!$organization->pricing_plan_id && $request->ai_auto_replay == Status::YES) {
            $notify[] = ['error', 'Please subscribe to a plan to enable AI auto reply'];
            return back()->withNotify($notify);
        }

        if (($organization->pricingPlan?->ai_auto_replay ?? Status::NO) != Status::YES && $request->ai_auto_replay == Status::YES) {
            $notify[] = ['error', 'AI auto reply is not available in your current plan'];
            return back()->withNotify($notify);
        }

        $widgetStyle                     = (array) ($organization->widget_style ?? []);
        $widgetStyle['type']             = $request->widget_icon;
        $widgetStyle['position']         = $request->widget_position;
        $widgetStyle['home_heading']     = $request->home_heading;
        $widgetStyle['home_message']     = $request->home_message;
        $widgetStyle['background_color'] = $request->background_color;
        $widgetStyle['text_color']       = $request->text_color;

        if (in_array($request->widget_icon, [Status::BAR, $barHorizontal, $barVertical], true)) {
            if (!$request->bar_icon_text) {
                $notify[] = ['error', 'Icon text is required for bar widget'];
                return back()->withNotify($notify);
            }
            $widgetStyle['bar_text'] = $request->bar_icon_text;
        }

        if ($request->widget_icon == Status::IMAGE) {
            $widgetStyle['heading']    = $request->image_heading;
            $widgetStyle['subheading'] = $request->image_subheading;
        }

        if ($request->widget_icon == Status::IMAGE && !$request->hasFile('widget_image') && empty($widgetStyle['image'])) {
            $notify[] = ['error', 'Please upload a widget image'];
            return back()->withNotify($notify);
        }

        if ($request->hasFile('widget_image')) {
            try {
                $widgetStyle['image'] = fileUploader($request->widget_image, getFilePath('widgetImage'), getFileSize('widgetImage'), $widgetStyle['image'] ?? null);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload widget image'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('home_user_image')) {
            try {
                $widgetStyle['home_user_image'] = fileUploader($request->home_user_image, getFilePath('widgetImage'), getFileSize('widgetImage'), $widgetStyle['home_user_image'] ?? null);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload home screen user image'];
                return back()->withNotify($notify);
            }
        }

        $organization->welcome_message        = $request->welcome_message;
        $organization->widget_status          = $request->widget_status;
        $organization->welcome_message_status = $request->welcome_message_status;
        $organization->ai_auto_replay         = $request->ai_auto_replay;
        $organization->widget_show_type       = $request->widget_show_type;
        $organization->widget_style           = $widgetStyle;
        $organization->save();

        $notify[] = ['success', 'Widget updated successfully'];
        return back()->withNotify($notify);
    }

    public function organizationAutomation() {
        $pageTitle    = "AI Automation";
        $organization = myOrganization();
        $informations = OrganizationInfo::searchable(['content'])
            ->where('organization_id', $organization->id)
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        return view('Template::user.organization.ai_automation', compact('pageTitle', 'organization', 'informations'));
    }

    public function informationStore(Request $request, $id = 0) {
        $request->validate([
            'content'    => 'required|array',
            'content.*'  => 'required|string|max:255',
        ]);

        $organizationId = organizationId();
        if ($id) {
            $information           = OrganizationInfo::where('organization_id', $organizationId)->findOrFail($id);
            $information->content  = $request->content[0];
            $information->save();

            $notify[] = ['success', 'Organization information updated successfully'];
        } else {
            $infos = [];
            foreach ($request->content as $key => $content) {
                $infos[] = [
                    'organization_id' => $organizationId,
                    'content'         => $content,
                    'status'          => Status::ENABLE,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }

            OrganizationInfo::insert($infos);

            $notify[] = ['success', 'Organization information saved successfully'];
        }
        return back()->withNotify($notify);
    }

    public function informationStatus($id) {
        $info = OrganizationInfo::where('organization_id', organizationId())->find($id);
        if (!$info) {
            abort(404);
        }
        $info->status = ($info->status == Status::ENABLE) ? Status::DISABLE : Status::ENABLE;
        $info->save();

        $notify[] = ['success', 'Status changed successfully'];
        return back()->withNotify($notify);
    }

    public function subscribePlan(Request $request) {
        $request->validate([
            'plan_id'        => 'required|exists:pricing_plans,id',
            'plan_type'      => 'required|in:' . Status::MONTHLY . ',' . Status::YEARLY,
            'payment_method' => 'nullable|in:wallet,direct',
        ]);

        $plan         = PricingPlan::active()->findOrFail($request->plan_id);
        $organization = myOrganization();

        if (!checkPlanValidity($plan)) {
            $notify[] = ['error', "Your total number of agents is greater than the plan’s agent limit."];
            return back()->withNotify($notify);
        }

        $planType = $request->plan_type;

        if ($organization->pricing_plan_id && $request->payment_method == 'direct') {
            return to_route('user.deposit.index', [$plan->id, $planType]);
        }

        if ($organization->pricing_plan_id) {
            $totalAmount  = ($request->plan_type == Status::YEARLY) ? $plan->yearly_price : $plan->monthly_price;

            $organization = myOrganization();
            $organization->balance -= $totalAmount;
            $organization->save();

            if ($organization->balance < $totalAmount) {
                $notify[] = ['error', 'Insufficient balance to complete the transaction. Please add funds to proceed.'];
                return back()->withNotify($notify);
            }

            $this->updatePlanData($organization, $plan, $planType, $totalAmount);

            $transaction                  = new Transaction();
            $transaction->user_id         = auth()->id();
            $transaction->organization_id = $organization->id;
            $transaction->amount          = $totalAmount;
            $transaction->post_balance    = $organization->balance;
            $transaction->charge          = 0;
            $transaction->trx_type        = '-';
            $transaction->details         = 'Subscribe Plan';
            $transaction->trx             = getTrx();
            $transaction->remark          = 'plan subscribe';
            $transaction->save();

            $notify[] = ['success', 'You have successfully subscribed to the plan!'];
            return to_route('user.home')->withNotify($notify);
        }

        if ($plan->free_trial_days > 0) {
            $organization->pricing_plan_id       = $plan->id;
            $organization->plan_expired_at       = now()->addDays((int) $plan->free_trial_days);
            $organization->plan_type             = $planType ?? 'monthly';
            if ($organization->plan_type === 'monthly') {
                $organization->ai_credit = $plan->ai_credit_limit_monthly;
                $organization->ai_auto_replay_credit = $plan->ai_auto_replay_credit_monthly;
            } else {
                $organization->ai_credit = $plan->ai_credit_limit_yearly;
                $organization->ai_auto_replay_credit = $plan->ai_auto_replay_credit_yearly;
            }

            $organization->widget_status         = Status::ENABLE;
            $organization->save();

            notify($organization->organizer, 'TRIAL_PLAN_SUBSCRIBE', [
                'amount'          => 0,
                'plan_name'       => $plan->name,
                'plan_type'       => $planType,
                'plan_expired_at' => $organization->plan_expired_at,
            ]);

            $notify[] = ['success', 'You have successfully subscribed to the plan!'];
            return to_route('user.home')->withNotify($notify);
        }

        return to_route('user.deposit.index', [$plan->id, $planType]);
    }

    private static function updatePlanData($organization, $plan, $planType, $amount) {
        OrganizationPlanService::applyPlan($organization, $plan, $planType);

        notify($organization->organizer, 'PLAN_SUBSCRIBE', [
            'amount'          => showAmount($amount, currencyFormat: false),
            'plan_name'       => $plan->name,
            'plan_type'       => $planType,
            'plan_expired_at' => $organization->plan_expired_at,
        ]);
    }
}
