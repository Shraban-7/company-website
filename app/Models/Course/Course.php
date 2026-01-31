<?php

namespace App\Models\Course;

use App\Models\CourseCategory;
use App\Models\CourseInstructor;
use App\Models\CourseRegistration;
use App\Models\CourseType;
use App\Models\CourseVenue;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function courseCategory()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function courseType()
    {
        return $this->belongsTo(CourseType::class, 'type_id');
    }

    public function courseVenue()
    {
        return $this->belongsTo(CourseVenue::class, 'venue_id');
    }

    public function courseInstructor()
    {
        return $this->belongsTo(CourseInstructor::class, 'instructor_id');
    }

    public function courseRegistration()
    {
        return $this->hasMany(CourseRegistration::class, 'course_id');
    }
}
