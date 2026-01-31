<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobInformation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    protected $table = 'job_informations';


    public function job_applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
