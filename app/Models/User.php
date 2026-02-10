<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
class User extends Model

{
    use HasApiTokens, Notifiable;
   protected $connection = 'mongodb';
   protected $collection = 'users';
   protected $fillable =['name','email','password','role','status','api_token'];
   protected $hidden =['password', 'remember_token','api_token',];


         #user has many teams
    public function teams()
    {
        return $this->belongsToMany(Team::class, null, 'user_ids', 'team_ids');
    }

     #a user can send many messages
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id', '_id');
    }

    #user has send many private messages
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id', '_id');
    }

}
