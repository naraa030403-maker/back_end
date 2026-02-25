<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'Role';
    protected $primaryKey = 'RoleID';
    public $timestamps = false;

    protected $fillable = ['RoleName'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'RoleID', 'RoleID');
    }
}
