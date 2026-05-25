<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    protected $table = 'question_bank';
    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
    ];
}
