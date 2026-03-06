<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'permissions'];

    protected $casts = [
        'permissions' => 'array',
    ];

   
    public function users()
    {
        return $this->belongsToMany(User::class);
}

protected static function booted()
    {
        static::deleting(function ($role) {
            $role->users()->detach();
        });
    }
    

}