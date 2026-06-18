<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_code',
        'admin_id',
        'customer_id',
        'service_id',
        'service_unit',
        'total_price',
        'payment_method',
        'payment_proof',
        'condition_photo',
        'status',
        'payment_status',
        'payment_proof_url',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'service_unit' => 'decimal:2',
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the admin who created this transaction.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Get the customer for this transaction.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the service for this transaction.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the images for this transaction.
     */
    public function images()
    {
        return $this->hasMany(TransactionImage::class);
    }
}