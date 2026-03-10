@extends('admin.layouts.app')

@section('content')
    <section id="main-content">
        <section class="wrapper">

            <h3><i class="fa fa-angle-right"></i> Sửa Quiz</h3>

            <div class="row mt">
                <div class="col-md-12">

                    <div class="content-panel" style="padding:30px">

                        <form action="{{ route('admin.quiz.update', $quiz->id) }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group mb-3">
                                        <label>Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $quiz->title }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Description</label>
                                        <textarea name="description" rows="4" class="form-control">{{ $quiz->description }}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Time Limit (minute)</label>
                                        <input type="number" name="time_limit" class="form-control"
                                            value="{{ $quiz->time_limit }}">
                                    </div>

                                </div>
                            </div>

                            <div class="mt-4">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Cập nhật
                                </button>

                                <a href="{{ route('admin.quiz.index') }}" class="btn btn-secondary">
                                    Quay lại
                                </a>

                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </section>
    </section>
@endsection
