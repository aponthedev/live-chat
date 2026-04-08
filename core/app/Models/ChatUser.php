<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class ChatUser extends Model
{
    use GlobalStatus;

    function user()
    {
        return $this->belongsTo(User::class);
    }

    function chat()
    {
        return $this->belongsTo(Chat::class);
    }
}
