@extends('admin.layouts.app')

@section('content')
    <section id="main-content">
        <section class="wrapper">

            <h3><i class="fa fa-angle-right"></i> Edit Question</h3>

            <div class="row mt">
                <div class="col-md-12">

                    <div class="content-panel" style="padding:30px">

                        <form action="{{ route('admin.question.update', $question->id) }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>Question</label>
                                <input type="text" name="question_text" class="form-control"
                                    value="{{ $question->question_text }}">
                            </div>

                            <br>

                            <label>Answers</label>

                            @foreach ($question->answers as $index => $answer)
                                <div class="form-group mb-2">

                                    <input type="text" name="answers[]" class="form-control"
                                        value="{{ $answer->answer_text }}">

                                </div>
                            @endforeach

                            <br>

                            <label>Correct Answer</label>

                            <select name="correct" class="form-control">

                                @foreach ($question->answers as $index => $answer)
                                    <option value="{{ $index }}" @if ($answer->is_correct) selected @endif>
                                        Answer {{ chr(65 + $index) }}
                                    </option>
                                @endforeach

                            </select>

                            <br>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update
                            </button>

                            <a href="{{ route('admin.quiz.index') }}" class="btn btn-secondary">
                                Quay lại
                            </a>

                        </form>

                    </div>
                </div>
            </div>

        </section>
    </section>
@endsection
