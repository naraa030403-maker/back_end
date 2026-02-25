<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profession extends Model
{
    protected $table = 'Profession';
    protected $primaryKey = 'ProfessionID';
    public $timestamps = false;

    protected $fillable = ['ProfessionName', 'Description', 'DepartmentID'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'DepartmentID', 'DepartmentID');
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'ProfessionID', 'ProfessionID');
    }
}
