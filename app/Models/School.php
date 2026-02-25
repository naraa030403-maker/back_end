<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $table = 'School';
    protected $primaryKey = 'SchoolID';
    public $timestamps = false;

    protected $fillable = ['SchoolName'];

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'SchoolID', 'SchoolID');
    }
}
