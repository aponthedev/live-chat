<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Deposit;
use App\Models\Organization;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Http\Request;

class OrganizationController extends Controller {
    public function all() {
        $pageTitle     = 'All Organizations';
        $organizations = $this->getData();
        return view('admin.organization.list', compact('pageTitle', 'organizations'));
    }

    public function active() {
        $pageTitle     = 'Active Organizations';
        $organizations = $this->getData('active');
        return view('admin.organization.list', compact('pageTitle', 'organizations'));
    }

    public function suspended() {
        $pageTitle     = 'Suspended Organizations';
        $organizations = $this->getData('suspended');
        return view('admin.organization.list', compact('pageTitle', 'organizations'));
    }

    public function emailUnverified() {
        $pageTitle     = 'Email Unverified Organizations';
        $organizations = $this->getData('emailUnverified');
        return view('admin.organization.list', compact('pageTitle', 'organizations'));
    }

    public function mobileUnverified() {
        $pageTitle     = 'Mobile Unverified Organizations';
        $organizations = $this->getData('mobileUnverified');
        return view('admin.organization.list', compact('pageTitle', 'organizations'));
    }

    private function getData($scope = null) {
        $query = Organization::searchable(['name'])
            ->filter(['widget_status'])
            ->withCount(['users' => function ($q) {
                $q->active();
            }]);
        if ($scope) {
            $query->$scope();
        }
        return $query->orderBy('id', 'desc')->paginate(getPaginate());
    }

    public function detail($id) {
        $organization     = Organization::with('organizer')->findOrFail($id);
        $user             = $organization->organizer;
        $pageTitle        = 'Organization Detail - ' . $organization->name;
        $totalDeposit     = Deposit::where('user_id', $user->id)->successful()->sum('amount');
        $totalActiveUsers = User::where('organization_id', $organization->id)->active()->count();
        $countries        = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $totalUsers       = User::where('organization_id', $organization->id)->count();
        $total_visitors = Visitor::where('organization_id', $organization->id)->count();
        $total_chats = Chat::where('organization_id', $organization->id)->count();

        return view('admin.organization.detail', compact('pageTitle', 'organization', 'user', 'totalDeposit', 'totalActiveUsers', 'countries', 'totalUsers', 'total_visitors', 'total_chats'));
    }

    public function update(Request $request, $id) {
        $organization = Organization::findOrFail($id);
        $user         = $organization->organizer;

        $countryData  = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryArray = (array) $countryData;
        $countries    = implode(',', array_keys($countryArray));

        $countryCode = $request->country;
        $country     = $countryData->$countryCode->country;
        $dialCode    = $countryData->$countryCode->dial_code;

        $request->validate([
            'mobile'  => 'required|string|max:40',
            'country' => 'required|in:' . $countries,
            'address' => 'nullable|string|max:255',
            'name'    => 'required|string|max:40',
        ]);

        $exists = User::where('mobile', $request->mobile)->where('dial_code', $dialCode)->where('id', '!=', $user->id)->exists();
        if ($exists) {
            $notify[] = ['error', 'The mobile number already exists.'];
            return back()->withNotify($notify);
        }

        $organization->name    = $request->name;
        $organization->address = $request->address;
        $organization->save();

        $user->mobile       = $request->mobile;
        $user->country_name = $country;
        $user->dial_code    = $dialCode;
        $user->country_code = $countryCode;
        $user->save();

        $notify[] = ['success', 'User details updated successfully'];
        return back()->withNotify($notify);
    }

    public function addSubBalance(Request $request, $id) {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $organization = Organization::findOrFail($id);
        $amount       = $request->amount;
        $trx          = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $organization->balance += $amount;

            $transaction->trx_type = '+';
            $transaction->remark   = 'balance_add';

            $notifyTemplate = 'BAL_ADD';

            $notify[] = ['success', 'Balance added successfully'];

        } else {
            if ($amount > $organization->balance) {
                $notify[] = ['error', $organization->name . ' doesn\'t have sufficient balance.'];
                return back()->withNotify($notify);
            }

            $organization->balance -= $amount;

            $transaction->trx_type = '-';
            $transaction->remark   = 'balance_subtract';

            $notifyTemplate = 'BAL_SUB';
            $notify[]       = ['success', 'Balance subtracted successfully'];
        }

        $organization->save();

        $transaction->organization_id = $organization->id;
        $transaction->amount          = $amount;
        $transaction->post_balance    = $organization->balance;
        $transaction->charge          = 0;
        $transaction->trx             = $trx;
        $transaction->details         = $request->remark;
        $transaction->save();

        notify($organization->organizer, $notifyTemplate, [
            'trx'          => $trx,
            'amount'       => showAmount($amount, currencyFormat: false),
            'remark'       => $request->remark,
            'post_balance' => showAmount($organization->balance, currencyFormat: false),
        ]);

        return back()->withNotify($notify);
    }

}
