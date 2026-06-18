<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionImage extends Model
{
    protected $fillable = [
        'transaction_id',
        'image_type',
        'url',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
