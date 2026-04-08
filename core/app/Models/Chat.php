<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Chat extends Model
{
    use GlobalStatus;

    protected $casts = [
        'activity_info'         => 'object',
    ];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function chatUsers()
    {
        return $this->hasMany(ChatUser::class);
    }

    public function organization()
    {
        return $this->belongsTo(User::class);
    }

    public function conversations()
    {
        return $this->hasMany(ChatConversation::class);
    }

    public function unseenConversations()
    {
        return $this->hasMany(ChatConversation::class)->unseen();
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => $this->badgeData(),
        );
    }

    public function badgeData()
    {
        $html = '';
        if ($this->status == Status::ENABLE) {
            $html = '<span class="badge badge--base-two">' . trans('Open') . '</span>';
        } else {
            $html = '<span class="badge badge--secondary">' . trans('Closed') . '</span>';
        }
        return $html;
    }
}
