<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Homework extends Model
{
     protected $fillable = ['title', 'description', 'deadline', 'course_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
