<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsType extends Model
{
    protected $table = 'NewsType';
    protected $primaryKey = 'NewsTypeID';
    public $timestamps = false;

    protected $fillable = ['NewsTypeName'];

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'NewsTypeID', 'NewsTypeID');
    }
}
