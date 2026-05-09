<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'category_id',
        'name',
        'desc',
        'stock',
        'price',
        'is_available'
    ];

    public function categories():BelongsTo
    {
        return $this->belongsTo(Category::class,'category_id','id');
    }

    public function order_items() : HasMany
    {
        return $this->hasMany(OrderItem::class,'product_id','id');
    }
}
