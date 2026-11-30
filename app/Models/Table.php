<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    protected $fillable = [
        'table_number',
        'is_active',
    ];

    protected $casts = [
        'table_number' => 'integer',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | العلاقات
    |--------------------------------------------------------------------------
    */

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | الطلب الحالي للطاولة
    |--------------------------------------------------------------------------
    */

    public function activeOrders(): HasMany
    {
        return $this->orders()
            ->whereNotIn('status', [
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | هل الطاولة مشغولة؟
    |--------------------------------------------------------------------------
    */

    public function isOccupied(): bool
    {
        return $this->activeOrders()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | هل الطاولة فاضية؟
    |--------------------------------------------------------------------------
    */

    public function isAvailableForOrder(): bool
    {
        return $this->is_active && !$this->isOccupied();
    }
}