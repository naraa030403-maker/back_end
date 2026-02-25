<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    protected $table = 'News';
    protected $primaryKey = 'NewsID';
    public $timestamps = false;

    protected $fillable = [
        'Title',
        'Content',
        'Image',
        'DepartmentID',
        'ProfessionID',
        'NewsTypeID',
        'CreatedBy',
        'Status',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'DepartmentID', 'DepartmentID');
    }

    public function profession(): BelongsTo
    {
        return $this->belongsTo(Profession::class, 'ProfessionID', 'ProfessionID');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(NewsType::class, 'NewsTypeID', 'NewsTypeID');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'CreatedBy', 'UserID');
    }
}
