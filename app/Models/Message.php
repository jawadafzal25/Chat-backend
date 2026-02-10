<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Message extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'messages';
    protected $guarded = [];

   /* protected $fillable = [
        'sender_id',
        'receiver_id',
        'channel_id',
        'type',
        'content',
        'attachments'
    ];*/

    // Message belongs to sender (User)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id', '_id');
    }

     # Message belongs to receiver for private user
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id', '_id');
    }

    // Message belongs to a channel only channel type
    public function channel()
    {
        return $this->belongsTo(Channel::class, 'channel_id', '_id');
    }

    # Sent messages
public function sentMessages()
{
    return $this->hasMany(Message::class, 'sender_id', '_id');
}

  #Received private messages
public function receivedMessages()
{
    return $this->hasMany(Message::class, 'receiver_id', '_id');
}
}
