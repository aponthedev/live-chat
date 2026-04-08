<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ChatConversation extends Model
{
    protected $casts = [
        'activity_info'         => 'object',
    ];
    protected $appends = ['image_link', 'created_at_formatted'];

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function imageLink(): Attribute
    {
        return new Attribute(
            get: fn () => $this->image? getImage(getFilePath('chats'). '/' . $this->image) : "",
        );
    }

    public function createdAtFormatted(): Attribute
    {
        return new Attribute(
            get: fn () => $this->created_at ? showDateTime($this->created_at) : '',
        );
    }

    public function scopeUnseen($query)
    {
        $query->where('seen', Status::NO);
    }

    public function scopeVisitor($query)
    {
        $query->where('show_to_visitor', Status::YES);
    }
}
