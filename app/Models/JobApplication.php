<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    protected $table = 'job_applications';

    public function job_informations()
    {
        return $this->belongsTo(JobInformation::class, 'job_information_id');
    }
}
