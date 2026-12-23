<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Picture extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    protected $primaryKey = 'pic_id';

    public function user(): BelongsTo
    {
        return $this->belongsTo('users', 'id', 'user_id');
    }
}
