<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Kết quả Quiz</title>

    <style>
        body {
            background: #f4f6f9;
        }

        .result-card {
            max-width: 600px;
            margin: auto;
            margin-top: 100px;
            border-radius: 15px;
        }

        .score {
            font-size: 40px;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card shadow result-card">

            <div class="card-header bg-primary text-white text-center">
                <h3>Kết quả bài Quiz</h3>
            </div>

            <div class="card-body text-center">

                <h4 class="mb-4">Bạn đã hoàn thành bài kiểm tra</h4>

                <div class="score text-success">
                    {{ $score }} / {{ $total }}
                </div>

                <p class="text-muted">Số câu trả lời đúng</p>

                <hr>

                <a href="{{ route('quiz.show', $quiz_id) }}" class="btn btn-primary">
                    Làm lại
                </a>

                <a href="/" class="btn btn-outline-secondary">
                    Trang chủ
                </a>

            </div>

        </div>

    </div>

</body>

</html>
