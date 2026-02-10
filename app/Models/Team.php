<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Team extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'teams';
     protected $guarded = [];

    /*protected $fillable = [
        'name',
        'description',
        'status'
    ];*/
    
    # Team  can belongs to a workspace
    public function workspace()
    {
        return $this->belongsTo(Workspace::class, 'workspace_id', '_id');
    }

      #a team contain many users
    public function users()
    {
        return $this->belongsToMany(User::class, null, 'team_ids', 'user_ids');
    }

    // a team contain many channels
    public function channels()
    {
        return $this->hasMany(Channel::class, 'team_id', '_id');
    }


}

