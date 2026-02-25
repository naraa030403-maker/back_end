<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    protected $table = 'User';
    protected $primaryKey = 'UserID';
    public $timestamps = false;

    const CREATED_AT = 'CreatedAt';

    protected $fillable = [
        'Username',
        'PasswordHash',
        'Email',
        'RoleID',
        'DepartmentID',
        'LastLogin',
        'Status',
    ];

    protected $hidden = ['PasswordHash'];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'RoleID', 'RoleID');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'DepartmentID', 'DepartmentID');
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'CreatedBy', 'UserID');
    }
}
