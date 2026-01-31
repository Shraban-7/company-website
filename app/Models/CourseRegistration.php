<?php

namespace App\Models;

use App\Models\CourseRegistrationFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Course;

class CourseRegistration extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function files(): HasMany
    {
        return $this->hasMany(CourseRegistrationFile::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function transaction_status(): HasOne
    {
        return $this->hasOne(CourseTransactionStatus::class);
    }
}
