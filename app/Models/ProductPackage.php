<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPackage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getFeaturesListAttribute()
    {
        $features = $this->attributes['features'];

        return explode(',', $features);
    }

    public function getNonFeaturesListAttribute()
    {
        $features = $this->attributes['non_features'];

        return is_null($features) ? [] : explode(',', $features);
    }
}
