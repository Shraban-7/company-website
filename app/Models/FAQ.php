<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'faqs';
    
    public function faqs()
    {
        return $this->belongsTo(FAQTopic::class);
    }
}
