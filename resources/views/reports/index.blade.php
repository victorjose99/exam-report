<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Reports</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        h1 {
            margin-bottom: 20px;
        }

        form {
            background: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        select,
        button {
            padding: 8px 12px;
            margin-right: 10px;
        }

        button {
            border: none;
            cursor: pointer;
            background: #333;
            color: white;
        }

        button:hover {
            background: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #eee;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <h1>Exam Reports</h1>

    <form method="GET" action="/reports">

        <select name="exam_id">

            @foreach($exams as $exam)

                <option value="{{ $exam->id }}"
                    {{ request('exam_id') == $exam->id ? 'selected' : '' }}>

                    {{ $exam->title }}

                </option>

            @endforeach

        </select>

        <button type="submit">
            View Report
        </button>

        <button type="submit" name="leaderboard" value="1">
            Top 10
        </button>

    </form>

    <table>

        <tr>
            <th>Student</th>
            <th>Correct</th>
            <th>Wrong</th>
            <th>Skipped</th>
            <th>Score</th>
            <th>Action</th>
        </tr>

        @foreach($attempts as $attempt)

            @php
                $correct = $attempt->answers
                    ->where('answer_status', 1)
                    ->count();

                $wrong = $attempt->answers
                    ->where('answer_status', 2)
                    ->count();

                $skip = $attempt->answers
                    ->where('answer_status', 3)
                    ->count();

                $score = $attempt->total;
            @endphp

            <tr>

                <td>{{ $attempt->user->name }}</td>
                <td>{{ $correct }}</td>
                <td>{{ $wrong }}</td>
                <td>{{ $skip }}</td>
                <td>{{ $score }}</td>

                <td>
                    <a href="{{ route('reports.result', $attempt->id) }}">
                        View Result
                    </a>
                </td>

            </tr>

        @endforeach

    </table>

</body>

</html>