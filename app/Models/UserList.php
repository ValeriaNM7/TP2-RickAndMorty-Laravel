<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserList extends Model
{
    protected $fillable = [
        'name',
        'type',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function characters()
    {
        return $this->belongsToMany(Character::class);
    }

    public function episodes()
    {
        return $this->belongsToMany(Episode::class);
    }
}