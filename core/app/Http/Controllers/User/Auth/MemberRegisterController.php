<?php

namespace App\Http\Controllers\User\Auth;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\MemberInvitation;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\UserNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class MemberRegisterController extends Controller
{

    use RegistersUsers;

    public function __construct()
    {
        parent::__construct();
    }

    public function showEmailJoinForm($invitationCode)
    {
        $pageTitle = "Join";

        $invitation = MemberInvitation::where('invitation_code', $invitationCode)->with('organization')->where('status', Status::NO)->firstOrFail();

        $type = "email";

        $organization = $invitation->organization;
        return view('Template::user.auth.join', compact('pageTitle', 'invitation', 'type', 'organization'));
    }

    protected function validator(array $data)
    {

        $passwordValidation = Password::min(6);

        if (gs('secure_password')) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        $agree = 'nullable';

        $rules = [
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => [
                'required',
                'string',
                'email',
                'unique:users,email',
                function ($attribute, $value, $fail) use ($data) {
                    if (($data['type'] ?? null) === 'email') {
                        $exists = MemberInvitation::where('email', $value)->exists();
                        if (!$exists) {
                            $fail('The provided email is not a valid invitation email.');
                        }
                    }
                },
            ],
            'password' => ['required', 'confirmed', $passwordValidation],
            'captcha' => 'sometimes|required',
            'invitation_id' => 'required|exists:member_invitations,id',
            'agree' => $agree,
        ];

        $messages = [
            'firstname.required' => 'The first name field is required',
            'lastname.required' => 'The last name field is required',
            'invitation_id.required' => 'The provided invitation is invalid.',
            'invitation_id.exists' => 'The provided invitation is invalid.'
        ];

        $validate = Validator::make($data, $rules, $messages);

        return $validate;
    }

    public function joinAgent(Request $request)
    {
        $this->validator($request->all())->validate();

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $role = Status::AGENT;

        $invitation = MemberInvitation::with('organization')->where('status', Status::NO)->where('email', $request->email)->find($request->invitation_id);

        if (!$invitation) {
            $notify[] = ['error', 'Invitation not found'];
            return back()->withNotify($notify);
        }

        if(!checkPlanValidity()) {
            return response()->json([
                'success' => false,
                'message' => 'The plan’s agent limit has been reached.',
            ]);
        }

        $organizationId = $invitation->organization_id;
        $role = $invitation->role;

        event(new Registered($user = $this->create($request->all(), $organizationId, $role)));

        $organizersManagers = User::where('organization_id', $organizationId)->where('status', Status::USER_ACTIVE)->whereIn('role', [Status::ORGANIZER, Status::MANAGER])->get();

        foreach ($organizersManagers as $organizerManager) {
            notify($organizerManager, 'NEW_MEMBER_JOIN', [
                'member_name' => $user->fullname,
                'organization_name' => $organizerManager->organization?->name
            ]);
        }

        $invitation->delete();

        $this->guard()->login($user);

        return $this->registered($request, $user)
            ?: redirect($this->redirectPath());
    }

    protected function create(array $data, $organizationId, $role)
    {

        //User Create
        $user = new User();
        $user->email = strtolower($data['email']);
        $user->firstname = $data['firstname'];
        $user->lastname = $data['lastname'];
        $user->password = Hash::make($data['password']);
        $user->ev = Status::YES;
        $user->sv = gs('sv') ? Status::NO : Status::YES;
        $user->ts = Status::DISABLE;
        $user->tv = Status::ENABLE;
        $user->has_organization = Status::NO;
        $user->organization_id = $organizationId;
        $user->role = $role;
        $user->save();

        $userNotification = new UserNotification();
        $userNotification->user_id = $user->organization->user_id;
        $userNotification->sender_id = $user->id;
        $userNotification->title = 'New member joined';
        $userNotification->click_url = urlPath('user.agent.index').'?search='.$user->email;
        $userNotification->save();

        
        //Login Log Create
        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();

        if ($exist) {
            $userLogin->longitude = $exist->longitude;
            $userLogin->latitude = $exist->latitude;
            $userLogin->city = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country = $exist->country;
        } else {
            $info = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude = isset($info['long']) ? implode(',', $info['long']) : '';
            $userLogin->latitude = isset($info['lat']) ? implode(',', $info['lat']) : '';
            $userLogin->city = isset($info['city']) ? implode(',', $info['city']) : '';
            $userLogin->country_code = isset($info['code']) ? implode(',', $info['code']) : '';
            $userLogin->country = isset($info['country']) ? implode(',', $info['country']) : '';
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;

        $userLogin->browser = isset($userAgent['browser']) ? $userAgent['browser'] : '';
        $userLogin->os = isset($userAgent['os_platform']) ? $userAgent['os_platform'] : '';
        $userLogin->save();
        

        return $user;
    }

    public function registered()
    {
        return to_route('user.home');
    }

}
