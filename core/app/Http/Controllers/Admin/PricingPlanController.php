<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\RequiredConfig;
use App\Models\PricingPlan;
use Illuminate\Http\Request;

class PricingPlanController extends Controller {
    public function index() {
        $pageTitle    = 'Pricing Plan';
        $pricingPlans = PricingPlan::orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.pricing_plan.index', compact('pageTitle', 'pricingPlans'));
    }

    public function create() {
        $pageTitle = 'Pricing New Plan';
        return view('admin.pricing_plan.create', compact('pageTitle'));
    }

    public function store(Request $request, $id = null) {
        $request->validate([
            'name'                          => 'required|string|max:255',
            'summary'                       => 'required|string|max:255',
            'monthly_price'                 => 'required|numeric',
            'yearly_price'                  => 'required|numeric',
            'agent_limit'                   => 'required|numeric',
            'chat_history_monthly'          => 'required|numeric',
            'chat_history_yearly'           => 'required|numeric',
            'ai_credit_limit_monthly'       => 'required|numeric',
            'ai_credit_limit_yearly'        => 'required|numeric',
            'ai_rewrite'                    => 'nullable',
            'ai_auto_replay_credit_monthly' => 'required|numeric',
            'ai_auto_replay_credit_yearly'  => 'required|numeric',
            'ai_auto_replay'                => 'nullable',
            'remove_branding'               => 'nullable',
            'free_trial_days'               => 'required|numeric|gte:0',
        ]);

        if ($request->agent_limit == 0) {
            $notify[] = ['error', 'Agent Limit must be greater than 0 or -1 for unlimited'];
            return back()->withInput()->withNotify($notify);
        }

        if ($request->chat_history_monthly == 0) {
            $notify[] = ['error', 'Chat history monthly must be greater than 0 or -1 for unlimited'];
            return back()->withInput()->withNotify($notify);
        }

        if ($request->chat_history_yearly == 0) {
            $notify[] = ['error', 'Chat history yearly must be greater than 0 or -1 for unlimited'];
            return back()->withInput()->withNotify($notify);
        }

        if ($id) {
            $pricingPlan = PricingPlan::findOrFail($id);
            $notify[]    = ['success', 'Pricing Plan updated successfully'];
        } else {
            $pricingPlan = new PricingPlan();
            $notify[]    = ['success', 'Pricing Plan created successfully'];
        }

        $pricingPlan->name                          = $request->name;
        $pricingPlan->summary                       = $request->summary;
        $pricingPlan->monthly_price                 = $request->monthly_price;
        $pricingPlan->yearly_price                  = $request->yearly_price;
        $pricingPlan->agent_limit                   = $request->agent_limit;
        $pricingPlan->chat_history_monthly          = $request->chat_history_monthly;
        $pricingPlan->chat_history_yearly           = $request->chat_history_yearly;
        $pricingPlan->ai_credit_limit_monthly       = $request->ai_credit_limit_monthly;
        $pricingPlan->ai_credit_limit_yearly        = $request->ai_credit_limit_yearly;
        $pricingPlan->ai_rewrite                    = $request->ai_rewrite ? Status::ENABLE : Status::DISABLE;
        $pricingPlan->ai_auto_replay_credit_monthly = $request->ai_auto_replay_credit_monthly;
        $pricingPlan->ai_auto_replay_credit_yearly  = $request->ai_auto_replay_credit_yearly;
        $pricingPlan->ai_auto_replay                = $request->ai_auto_replay ? Status::ENABLE : Status::DISABLE;
        $pricingPlan->remove_branding               = $request->remove_branding ? Status::ENABLE : Status::DISABLE;
        $pricingPlan->free_trial_days               = $request->free_trial_days;
        $pricingPlan->save();

        RequiredConfig::configured('pricing_plan');

        return to_route('admin.pricing.plan.index')->withNotify($notify);
    }

    public function edit($id) {
        $pageTitle   = 'Update Plan';
        $pricingPlan = PricingPlan::findOrFail($id);
        return view('admin.pricing_plan.create', compact('pageTitle', 'pricingPlan'));
    }

    public function status($id) {
        return PricingPlan::changeStatus($id);
    }
}
