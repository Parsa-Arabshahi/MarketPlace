<?php

namespace App\Modules\Product\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use App\Modules\Seller\Models\Seller;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'price_toman',
        'stock',
    ];
    protected function casts(): array
    {
        return ['price_toman' => 'integer', 'stock' => 'integer'];
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
