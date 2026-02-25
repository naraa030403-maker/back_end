<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $table = 'Department';
    protected $primaryKey = 'DepartmentID';
    public $timestamps = false;

    protected $fillable = ['DepartmentName', 'SchoolID', 'Logo', 'Description'];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'SchoolID', 'SchoolID');
    }

    public function professions(): HasMany
    {
        return $this->hasMany(Profession::class, 'DepartmentID', 'DepartmentID');
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'DepartmentID', 'DepartmentID');
    }
}
