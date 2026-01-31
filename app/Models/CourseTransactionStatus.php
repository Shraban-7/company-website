<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseTransactionStatus extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'course_transaction_status';
}
