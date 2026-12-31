<?php

namespace App\Models;

use CmsBuilder\Ecommerce\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'product_id',
        'variation_id',
        'product_name',
        'quantity',
        'price',
        'attributes'
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function productVariation()
    {
        return $this->belongsTo(ProductVariation::class, 'variation_id');
    }

    public function scopeForVendor($query, $vendorId)
    {
        return $query->where(function ($q) use ($vendorId) {
            $q->whereHas('product', fn ($p) => $p->where('vendor_id', $vendorId))
              ->orWhereHas('productVariation.product', fn ($p) => $p->where('vendor_id', $vendorId));
        });
    }
}
