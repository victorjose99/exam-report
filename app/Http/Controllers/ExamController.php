<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAnswer;
use Illuminate\Http\Request;
use App\Models\ExamAttempt;


class ExamController extends Controller
{

    public function index(Request $request)
    {

        $exams = Exam::all();

        $attempts = collect();

        if ($request->exam_id) {

            $attempts = ExamAttempt::with([
                'user',
                'answers'
            ])
                ->where('exam_id', $request->exam_id)
                ->where('exam_status', 'submitted')
                ->get();

            foreach ($attempts as $attempt) {

                $attempt->correct = $attempt->answers
                    ->where('answer_status', 1)
                    ->count();

                $attempt->wrong = $attempt->answers
                    ->where('answer_status', 2)
                    ->count();

                $attempt->skipped = $attempt->answers
                    ->where('answer_status', 3)
                    ->count();

                $attempt->total = $attempt->score;
            }

            if ($request->leaderboard) {

                $attempts = $attempts
                    ->sortByDesc('score')
                    ->take(10);
            }
        }

        return view('reports.index', compact(
            'exams',
            'attempts'
        ));
    }

    public function viewResult($attemptId)
    {
        
        $attempt = ExamAttempt::with([
            'user',
            'answers.question'
        ])->findOrFail($attemptId);

        $questions = $attempt->questions()->get();

        $correctAnswers = ExamAnswer::where(
            'attempt_id',
            $attemptId
        )
            ->get([
                'question_id',
                'answer_correct',
                'answer_submitted'
            ]);



        $correct = $attempt->answers
            ->where('answer_status', 1)
            ->count();

        $wrong = $attempt->answers
            ->where('answer_status', 2)
            ->count();

        $skipped = $attempt->answers
            ->where('answer_status', 3)
            ->count();

        $score = $correct;

        return view('reports.result', compact(
            'attempt',
            'questions',
            'correctAnswers',
            'correct',
            'wrong',
            'skipped',
            'score'
        ));
    }
}
