<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    protected $table = 'exam_attempt';
    protected $casts = [
        'question_id'=>'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function questions()
    {
        return QuestionBank::whereIn(
            'id',
            $this->question_id ?? []
        );
    }
    public function answers()
    {
        return $this->hasMany(
            ExamAnswer::class,
            'attempt_id'
        );
    }
}
