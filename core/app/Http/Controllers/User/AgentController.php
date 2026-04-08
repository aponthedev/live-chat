<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\MemberInvitation;
use Illuminate\Http\Request;
use App\Models\User;

class AgentController extends Controller
{
    public function index()
    {
        $pageTitle = 'Agents';
        $agents = User::searchable(['email'])
            ->where('organization_id', organizationId())
            ->when(request('role') != "", function ($query) {
                $query->where('role', request('role'));
            })
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        $totalPendingAgents = MemberInvitation::where('organization_id', organizationId())->orderBy('id', 'desc')->count();
        return view('Template::user.agent.index', compact('pageTitle', 'agents', 'totalPendingAgents'));
    }

    public function changeStatus(Request $request)
    {
        $authUser = auth()->user();
        if ($authUser->role == Status::AGENT) {
            return response()->json([
                'success' => false,
                'message' => 'You can not change agent status',
            ]);
        }

        $user = User::where('organization_id', $authUser->organization_id)->find($request->id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ]);
        }

        if ($user->id == $authUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can not change your own status',
            ]);
        }

        if ($user->has_organizer) {
            return response()->json([
                'success' => false,
                'message' => 'You can not change organizer status',
            ]);
        }

        $totalUser = User::where('status', Status::ENABLE)->where('organization_id', organizationId())->count();
        $plan = myOrganization()->pricingPlan ?? null;

        if ($user->status == Status::DISABLE && $plan && $plan->agent_limit != -1 && $totalUser >= $plan->agent_limit) {
            $limit = $plan?->agent_limit ?? "";

            return response()->json([
                'success' => false,
                'message' => "The plan’s agent limit ({$limit}) has been reached. Please upgrade your plan.",
            ]);
        }



        $user->status = ($user->status == Status::ENABLE) ? Status::DISABLE : Status::ENABLE;
        if ($user->status == Status::DISABLE) {
            $user->online_status = Status::DISABLE;
        }
        $user->save();

        return response()->json([
            'success' => true,
            'status' => $user->status,
            'online_status' => $user->online_status,
            'message' => 'Status changed successfully',
        ]);
    }

    public function changeOnlineStatus(Request $request)
    {
        $authUser = auth()->user();
        if ($authUser->role == Status::AGENT) {
            return response()->json([
                'success' => false,
                'message' => 'You can not change agent status',
            ]);
        }

        $user = User::where('organization_id', $authUser->organization_id)->find($request->id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ]);
        }

        if ($user->has_organizer) {
            return response()->json([
                'success' => false,
                'message' => 'You can not change organizer status',
            ]);
        }

        if ($user->status == Status::DISABLE) {
            return response()->json([
                'success' => false,
                'message' => 'User is disabled',
            ]);
        }

        $user->online_status = $user->online_status ? Status::DISABLE : Status::ENABLE;
        $user->save();

        return response()->json([
            'success' => true,
            'online_status' => $user->online_status,
            'message' => 'Online status changed successfully',
        ]);
    }


    public function sendInvitation(Request $request)
    {
        $roles = implode(",", [Status::ORGANIZER, Status::MANAGER, Status::AGENT]);
        $request->validate([
            'email' => 'required|array',
            'email.*' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    $existsInInvitations = MemberInvitation::where('email', $value)->exists();
                    $existsInUsers = User::where('email', $value)->exists();

                    if ($existsInInvitations) {
                        $fail('This email address has already been invited.');
                    } elseif ($existsInUsers) {
                        $fail('This email address is already registered as a user.');
                    }
                },
            ],
            'role' => 'required|array',
            'role.*' => 'required|in:' . $roles,
        ], [
            'email.*.unique' => 'This email address is already registered.',
        ]);

        $organization = myOrganization();

        if (!checkPlanValidity($organization->pricingPlan)) {
            return response()->json([
                'success' => false,
                'message' => "The plan’s agent limit ({$organization->pricingPlan?->agent_limit}) has been reached. Please upgrade your plan.",
            ]);
        }

        if ($organization->pricingPlan) {
            $allowAgent = $organization->pricingPlan->agent_limit - $organization->users()->active()->count();
            if ($request->agent_limit > $allowAgent) {
                return response()->json([
                    'success' => false,
                    'message' => "You can only add {$allowAgent} more agent(s) under your current plan.",
                ]);
            }
        }

        foreach ($request->email as $key => $email) {
            $invitation = new MemberInvitation();
            $invitation->email = $email;
            $invitation->organization_id = $organization->id;
            $invitation->role = $request->role[$key];
            $invitation->invitation_code = rand(100, 999) . strtolower(getTrx(40)) . rand(100, 999);
            $invitation->save();

            notify($invitation, 'REGISTRATION_INVITATION', [
                'organization_name' => $organization->name,
                'invitation_link' => route('user.invitation.member.join', $invitation->invitation_code),
            ], ['email']);
        }

        $notify[] = ['success', 'Invitation sent successfully'];
        return to_route('user.agent.pending')->withNotify($notify);
    }

    public function checkUser(Request $request)
    {
        $exist['data'] = false;
        $exist['type'] = null;
        if ($request->email) {
            $exist['data'] = User::where('email', $request->email)->exists();
            if (!$exist['data']) {
                $exist['data'] = MemberInvitation::where('email', $request->email)->exists();
            }
            $exist['type'] = 'email';
            $exist['field'] = 'Email';
        }
        return response($exist);
    }

    public function pendingAgent()
    {
        $pageTitle = 'Pending Invitations';
        $agents = MemberInvitation::searchable(['email'])->where('organization_id', organizationId())->orderBy('id', 'desc')->paginate(getPaginate());
        $totalPendingAgents = $agents->count();

        return view('Template::user.agent.pending', compact('pageTitle', 'agents', 'totalPendingAgents'));
    }


    public function deleteInvitation($id)
    {
        $member = MemberInvitation::where('organization_id', organizationId())->findOrFail($id);
        $member->delete();

        $notify[] = ['success', 'Invitation has been deleted'];
        return back()->withNotify($notify);
    }
}
