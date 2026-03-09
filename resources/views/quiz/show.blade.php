<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Quiz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0ebf8;
        }

        .quiz-header {
            background: #673ab7;
            height: 10px;
            border-radius: 5px 5px 0 0;
        }

        .quiz-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>

<body>

    <div class="container mt-5" style="max-width:700px">

        <!-- Title -->
        <div class="quiz-card mb-4">
            <div class="p-4 d-flex justify-content-between align-items-center">
                <h4>{{ $quiz->title }}</h4>

                <div class="badge bg-danger fs-6">
                    Time left: <span id="timer"></span>
                </div>
            </div>
        </div>

        <!-- Question -->
        <form method="POST" action="{{ route('quiz.submit', $quiz->id) }}">
            @csrf

            @foreach ($questions as $index => $question)
                <div class="quiz-card mb-4">
                    <div class="p-4">

                        <h5 class="mb-3">
                            {{ $index + 1 }}. {{ $question->question_text }}
                        </h5>

                        @foreach ($question->answers as $answer)
                            <div class="form-check mb-2">

                                <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]"
                                    value="{{ $answer->id }}">

                                <label class="form-check-label">
                                    {{ $answer->answer_text }}
                                </label>

                            </div>
                        @endforeach

                    </div>
                </div>
            @endforeach

            <!-- Submit -->
            <div class="text-end mb-5">
                <button class="btn btn-primary px-4">
                    Submit
                </button>
            </div>

        </form>
    </div>
    <script>
        let time = {{ $quiz->time_limit }} * 60;
        let timerElement = document.getElementById("timer");

        function updateTimer() {

            let minutes = Math.floor(time / 60);
            let seconds = time % 60;

            seconds = seconds < 10 ? "0" + seconds : seconds;

            timerElement.innerHTML = minutes + ":" + seconds;

            if (time <= 0) {
                alert("Hết thời gian! Bài sẽ tự nộp.");
                document.querySelector("form").submit();
            }

            time--;
        }

        setInterval(updateTimer, 1000);

        updateTimer();
    </script>
</body>

</html>
