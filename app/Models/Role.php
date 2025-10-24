<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    const USER = 1;
    const ADMIN = 2;
    const SUPER_ADMIN = 3;

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }
}
