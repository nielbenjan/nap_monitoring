<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Subscriber extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'subscriber_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'account_no', 'serial_no', 'nap_id', 'nap_port', 'original_port', 'subscriber_name',
        'subscriber_phone', 'subscriber_email', 'subscriber_address', 'package_id',
        'activation_date', 'status', 'coordinates', 'latitude', 'longitude', 'user_id',
        'green_tag', 'modem_id', 'subscription_start_date', 'billing_frequency',
        'next_billing_date', 'last_invoice_date', 'auto_invoice', 'outstanding_balance',
        'credit_limit', 'payment_terms',
    ];

    protected function casts(): array
    {
        return [
            'activation_date' => 'date', 'subscription_start_date' => 'date',
            'next_billing_date' => 'date', 'last_invoice_date' => 'date',
            'auto_invoice' => 'boolean', 'outstanding_balance' => 'decimal:2',
            'credit_limit' => 'decimal:2', 'latitude' => 'decimal:8', 'longitude' => 'decimal:8',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Subscriber $subscriber) {
            $subscriber->subscriber_id ??= (string) Str::ulid();
        });
    }
}
