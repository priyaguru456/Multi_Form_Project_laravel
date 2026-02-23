<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    //
    protected $fillable = [
        'name','email','phone','parent_name','dob','gender','address','city','state','pincode',
        'qualification','course','college','year','marks',
        'school10','marks10','school12','marks12',
        'position','company','location','start_date','end_date','experience','salary','description',
        'skills','languages','portfolio','preferred_location'
    ];
}
