<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SwRole extends Model
{
    protected $fillable = ['name', 'module', 'guard_name'];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(SwPermission::class, 'sw_permission_role', 'role_id', 'permission_id');
    }
}
