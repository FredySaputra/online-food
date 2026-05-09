<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'order_date',
        'total_amount',
        'status'
    ];

    public function users() : BelongsTo
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function order_items() : HasMany
    {
        return $this->hasMany(OrderItem::class,'order_id','id');
    }
}
