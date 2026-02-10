<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Workspace extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'workspaces';

    protected $fillable = [
        'name',
        'description',
        'company_email',
        'status'
    ];
    public $timestamps = true ;

    // Workspace has many teams
    public function teams()
    {
        return $this->hasMany(Team::class, 'workspace_id', '_id');
    }
}

