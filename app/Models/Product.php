<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function information()
    {
        return $this->hasOne(ProductInformation::class, 'product_id');
    }

    public function objectives()
    {
        return $this->hasMany(ProductObjective::class, 'product_id');
    }

    public function key_features()
    {
        return $this->hasMany(ProductKeyFeature::class, 'product_id');
    }

    public function features()
    {
        return $this->hasMany(ProductFeature::class, 'product_id');
    }

    public function modules()
    {
        return $this->hasMany(ProductModule::class, 'product_id');
    }

    public function packages()
    {
        return $this->hasMany(ProductPackage::class, 'product_id');
    }
}
