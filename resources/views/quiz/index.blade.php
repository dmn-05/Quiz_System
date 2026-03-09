@extends('layouts.app')

@section('content')
    <h2>Quiz List</h2>

    @foreach ($quizzes as $quiz)
        <div>

            <h3>{{ $quiz->title }}</h3>

            <a href="/quiz/{{ $quiz->id }}">
                Start Quiz
            </a>

        </div>
    @endforeach
@endsection
