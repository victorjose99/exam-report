<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        h1,
        h2,
        h3,
        h4 {
            margin-bottom: 10px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 15px;
        }

        .summary-table th,
        .summary-table td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        .summary-table th {
            background: #eee;
        }

        .question-box {
            background: white;
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
        }

        .status-correct {
            color: green;
            font-weight: bold;
        }

        .status-wrong {
            color: red;
            font-weight: bold;
        }

        .status-skipped {
            color: orange;
            font-weight: bold;
        }

        .option-list {
            list-style: none;
            padding-left: 0;
        }

        .option-item {
            margin-bottom: 10px;
            padding: 10px;
            border-left: 4px solid #ccc;
            background: #fafafa;
        }

        .correct-answer {
            background: #d4edda;
            border-left-color: green;
        }

        .wrong-answer {
            background: #f8d7da;
            border-left-color: red;
        }

        .actual-correct {
            background: #e8eaf6;
            border-left-color: #6366f1;
        }

        .answer-note {
            margin-left: 10px;
            font-weight: bold;
        }

        .info-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px;
            margin-top: 15px;
        }
    </style>

</head>

<body>

    <h1>Student Result</h1>

    <h3>Student: {{ $attempt->user->name }}</h3>

    <hr>

    <h2>Summary</h2>

    <table class="summary-table">

        <tr>
            <th>Total Correct</th>
            <th>Total Wrong</th>
            <th>Total Skipped</th>
            <th>Final Score</th>
        </tr>

        <tr>
            <td>{{ $correct }}</td>
            <td>{{ $wrong }}</td>
            <td>{{ $skipped }}</td>
            <td>{{ $score }}</td>
        </tr>

    </table>

    <br><br>

    <h2>Question Wise Breakdown</h2>

    @foreach($questions as $index => $question)

        @php
            $answerData = $correctAnswers->where('question_id', $question->id)->first();

            $correctAnswerArray = $answerData ? json_decode($answerData->answer_correct, true) : [];
            $submittedAnswerArray = $answerData ? json_decode($answerData->answer_submitted, true) : [];

            $correctAnswerValue = is_array($correctAnswerArray) && count($correctAnswerArray) > 0 ? $correctAnswerArray[0] : null;
            $submittedAnswerValue = is_array($submittedAnswerArray) && count($submittedAnswerArray) > 0 ? $submittedAnswerArray[0] : null;

            $isCorrect = (
                $correctAnswerValue !== null &&
                $submittedAnswerValue !== null &&
                $correctAnswerValue == $submittedAnswerValue
            );

            $correctAnswerText = (
                $correctAnswerValue !== null &&
                isset($question->options[$correctAnswerValue - 1])
            )
                ? $question->options[$correctAnswerValue - 1]
                : 'N/A';
        @endphp

        <div class="question-box">

            <h3>
                Q{{ $index + 1 }}. {{ strip_tags($question->title) }}
            </h3>

            @if($submittedAnswerValue === null)

                <p class="status-skipped">
                    Status: Skipped
                </p>

            @else

                <p>
                    <strong>Status:</strong>

                    @if($isCorrect)
                        <span class="status-correct">✓ Correct</span>
                    @else
                        <span class="status-wrong">✗ Wrong</span>
                    @endif
                </p>

            @endif

            <hr>

            <h4>Options:</h4>

            <ul class="option-list">

                @foreach($question->options as $optionIndex => $option)

                    @php
                        $optionNumber = $optionIndex + 1;

                        $isSubmitted = (
                            $submittedAnswerValue !== null &&
                            $submittedAnswerValue == $optionNumber
                        );

                        $isCorrectOption = (
                            $correctAnswerValue !== null &&
                            $correctAnswerValue == $optionNumber
                        );

                        $class = 'option-item';

                        if ($isSubmitted && $isCorrect) {
                            $class .= ' correct-answer';
                        } elseif ($isSubmitted && !$isCorrect) {
                            $class .= ' wrong-answer';
                        } elseif (!$isSubmitted && $isCorrectOption) {
                            $class .= ' actual-correct';
                        }
                    @endphp

                    <li class="{{ $class }}">

                        {{ $option }}

                        @if($isSubmitted && $optionNumber == $submittedAnswerValue)

                            @if($isCorrect)

                                <span class="answer-note status-correct">
                                    ✓ Your Answer
                                </span>

                            @else

                                <span class="answer-note status-wrong">
                                    ✗ Your Answer - Wrong
                                </span>

                            @endif

                        @endif

                        @if($isCorrectOption && $submittedAnswerValue != $optionNumber)

                            <span class="answer-note" style="color:#6366f1;">
                                ✓ Correct Answer
                            </span>

                        @endif

                    </li>

                @endforeach

            </ul>

            @if($submittedAnswerValue !== null && !$isCorrect)

                <div class="info-box">

                    <strong>
                        Correct Answer:
                    </strong>

                    Option {{ $correctAnswerValue }}:
                    {{ $correctAnswerText }}

                </div>

            @endif

        </div>

    @endforeach

</body>

</html>