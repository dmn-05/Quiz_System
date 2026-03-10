@extends('layouts.app')

@section('content')
    <style>
        body {
            background: #f4f6f9;
        }

        .quiz-card {
            transition: 0.3s;
        }

        .quiz-card:hover {
            transform: translateY(-5px);
        }
    </style>


    <!-- QUIZ LIST -->

    <div class="container mt-5">

        <h2 class="mb-4">Quiz List</h2>

        <div class="row g-4">


            <!-- QUIZ ITEM -->
            @foreach ($quizzes as $quiz)
                <div class="col-md-4">

                    <div class="card shadow quiz-card">

                        <div class="card-body">

                            <h5 class="card-title">{{ $quiz->title }}</h5>

                            <p class="card-text text-muted">
                                {{ $quiz->description }}
                            </p>

                            <a href="{{ route('quiz.show', $quiz->id) }}" class="btn btn-primary">
                                Start Quiz
                            </a>

                        </div>

                    </div>

                </div>
            @endforeach
        </div>

    </div>
@endsection
