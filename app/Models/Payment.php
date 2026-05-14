<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'request_id',
        'amount',
        'status',
        'method',
        'transaction_ref',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }
}
