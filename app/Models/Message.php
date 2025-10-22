<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'from',
        'to',
        'content',
    ];
    public function from():BelongsTo
    {
        return $this->belongsTo(User::class, 'from');
    }
    public function to():BelongsTo
    {
        return $this->belongsTo(User::class, 'to');
    }
}
