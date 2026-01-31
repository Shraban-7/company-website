<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];
    
    protected $casts = [
        'created_at' => 'date',
        'updated_at' => 'date',
    ];
    
    public function category()
    {
        return $this->belongsTo(BlogCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_tag', 'tag_id', 'blog_id');
    }

    public function getThumbnailAttribute()
    {
        if($this->attributes['banner'] != null) {
            return storage_url($this->$this->attributes['banner']);
        }

        return storage_url('images/thumbnail.jpg');
    }
}
