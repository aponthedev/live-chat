<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\UserNotify;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, UserNotify;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'ver_code',
        'balance',
    ];

    protected $appends = ['image_link', 'fullname'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'ver_code_send_at' => 'datetime',
    ];

    public function loginLogs()
    {
        return $this->hasMany(UserLogin::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('id', 'desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }


    public function tickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function fullname(): Attribute
    {
        return new Attribute(
            get: fn() => $this->firstname . ' ' . $this->lastname,
        );
    }

    public function imageLink(): Attribute
    {
        return new Attribute(
            get: fn() => getImage(getFilePath('userProfile') . '/' . $this->image, avatar: true),
        );
    }

    public function mobileNumber(): Attribute
    {
        return new Attribute(
            get: fn() => $this->dial_code . $this->mobile,
        );
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function isOrganizer()
    {
        return $this->role == Status::ORGANIZER;
    }

    public function isManager()
    {
        return $this->role == Status::MANAGER;
    }

    public function isAgent()
    {
        return $this->role == Status::AGENT;
    }

    // SCOPES
    public function scopeAgent($query)
    {
        return $query->where('role', Status::AGENT);
    }

    // SCOPES
    public function scopeOrganizer($query)
    {
        return $query->where('has_organization', Status::YES);
    }

    public function scopeActive($query)
    {
        return $query->where('status', Status::USER_ACTIVE)->where('ev', Status::VERIFIED)->where('sv', Status::VERIFIED);
    }

    public function scopeBanned($query)
    {
        return $query->where('status', Status::USER_BAN);
    }

    public function scopeEmailUnverified($query)
    {
        return $query->where('ev', Status::UNVERIFIED);
    }

    public function scopeMobileUnverified($query)
    {
        return $query->where('sv', Status::UNVERIFIED);
    }

    public function scopeEmailVerified($query)
    {
        return $query->where('ev', Status::VERIFIED);
    }

    public function scopeMobileVerified($query)
    {
        return $query->where('sv', Status::VERIFIED);
    }

    public function scopeWithBalance($query)
    {
        return $query->where('balance', '>', 0);
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }

    public function roleText(): Attribute
    {
        return Attribute::get(function () {
            if ($this->role == Status::ORGANIZER) {
                return trans('Organizer');
            } elseif ($this->role == Status::MANAGER) {
                return trans('Manager');
            } else {
                return trans('Agent');
            }
        });
    }

    public function roleBadge(): Attribute
    {
        return new Attribute(
            get: fn() => $this->roleData(),
        );
    }

    public function roleData()
    {
        $html = '';
        if ($this->role == Status::ORGANIZER) {
            $html = '<span class="badge badge--success">Organizer</span>';
        } elseif ($this->role == Status::MANAGER) {
            $html = '<span class="badge badge--primary">Manager</span>';
        } else {
            $html = '<span class="badge badge--secondary">Agent</span>';
        }
        return $html;
    }

     public function roleNameToId(string|int $role): int
    {
        if (is_numeric($role)) {
            return (int) $role;
        }

        return match (strtolower($role)) {
            'organizer' => Status::ORGANIZER,
            'manager' => Status::MANAGER,
            'agent' => Status::AGENT,
            default => (int) $role,
        };
    }

    public function hasAnyRoleId(int ...$roleIds): bool
    {
        return in_array((int) $this->role, $roleIds, true);
    }

    public function hasAnyRoleName(string ...$roles): bool
    {
        $ids = array_map([$this, 'roleNameToId'], $roles);
        return $this->hasAnyRoleId(...$ids);
    }


}
