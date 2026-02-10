<?php

namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;

class Channel extends Model
{
    protected $connection ='mongodb';
    protected $collection = 'channels';
     protected $guarded = [];
    /*protected $fillable = [
            'name',
            'description',
            'type',
            'status'

    ];*/
    
    # Channel belongs to a team
    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id', '_id');
    }

    // Channel has many messages
    public function messages()
    {
        return $this->hasMany(Message::class, 'channel_id', '_id');
    }

}

