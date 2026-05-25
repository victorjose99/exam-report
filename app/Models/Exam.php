<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }
}
