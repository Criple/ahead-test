<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Beast extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'cage_id',
        'species',
        'name',
        'age',
        'description',
        'image_path'
    ];

    public function cage(): BelongsTo
    {
        return $this->belongsTo(Cage::class);
    }

}
