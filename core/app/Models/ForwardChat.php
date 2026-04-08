<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class ForwardChat extends Model
{
    use GlobalStatus;
    
    public function chat() {
        return $this->belongsTo(Chat::class);
    }
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function forwarded() {
        return $this->belongsTo(User::class, 'forward_by');
    }
}
