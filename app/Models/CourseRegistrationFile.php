<?php

namespace App\Models;

use App\Models\CourseRegistration;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseRegistrationFile extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function courseRegistration(): BelongsTo
    {
        return $this->belongsTo(CourseRegistration::class);
    }

    public function image()
    {
        return $this->belongsTo(CourseRegistration::class, 'course_registration_id');
    }
}
