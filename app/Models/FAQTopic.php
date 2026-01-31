<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FAQTopic extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'faq_topics';
    
    public function faqs()
    {
        return $this->hasMany(Faq::class, 'topic_id');
    }
}
