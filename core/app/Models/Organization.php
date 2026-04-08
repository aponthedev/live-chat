<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model {
    use GlobalStatus;

    protected $casts = [
        'widget_style' => 'object'
    ];

    public function organizer() {
        return $this->belongsTo(User::class, 'user_id');

    }

    public function pricingPlan() {
        return $this->belongsTo(PricingPlan::class);
    }

    public function informations() {
        return $this->hasMany(OrganizationInfo::class);
    }

    public function users() {
        return $this->hasMany(User::class);

    }

    public function scopeActive($query) {
        return $query->where('is_suspended', Status::NO);
    }

    public function scopeWidgetActive($query) {
        return $query->where('widget_status', Status::YES);
    }

    public function scopeSuspended($query) {
        return $query->where('is_suspended', Status::YES);
    }

    public function scopeEmailUnverified($query) {
        return $query->whereHas('organizer', function ($query) {
            $query->emailUnverified();
        });
    }

    public function scopeMobileUnverified($query) {
        return $query->whereHas('organizer', function ($query) {
            $query->mobileUnverified();
        });
    }

    public function statusBadge(): Attribute {
        return new Attribute(
            get: fn() => $this->badgeData(),
        );
    }

    public function badgeData() {
        $html = '';
        if ($this->is_suspended == Status::ENABLE) {
            $html = '<span class="badge badge--danger">' . trans('Suspended') . '</span>';
        } else {
            $html = '<span class="badge badge--success">' . trans('Enabled') . '</span>';
        }
        return $html;
    }

    public function widgetStatusBadge(): Attribute {
        return new Attribute(
            get: fn() => $this->widgetBadgeData(),
        );
    }

    public function widgetBadgeData() {
        $html = '';
        if ($this->widget_status == Status::ENABLE) {
            $html = '<span class="badge badge--success">' . trans('Enabled') . '</span>';
        } else {
            $html = '<span class="badge badge--danger">' . trans('Disabled') . '</span>';
        }
        return $html;
    }
}
