<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }
}
