<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogTag extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $tabl = 'blog_tags';

    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_tag', 'blog_id', 'tag_id');
    }
}
