@extends('admin.layouts.app')
@section('content')
    <section id="main-content">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i>Quiz</h3>

            <div class="row mt">
                <div class="col-md-12 mt">
                    <div class="content-panel">
                        <table class="table table-hover">
                            <h4><i class="fa fa-angle-right"></i>Danh sách Quiz</h4>
                            <a href="{{ route('admin.quiz.create') }}"
                                                class="btn btn-success btn-xs" style="margin-left: 20px; height: 30px; font-size: 18px" >Thêm Quiz</a>
                            <hr>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Time_Limit</th>
                                    <th>Create_By</th>
                                    <th>Create_At</th>
                                    <th>Update_At</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($quizzes as $quiz)
                                    <tr>
                                        <td>{{ $quiz->id }}</td>
                                        <td>{{ $quiz->title }}</td>
                                        <td>{{ $quiz->description }}</td>
                                        <td>{{ $quiz->time_limit }}</td>
                                        <td>{{ $quiz->created_by }}</td>
                                        <td>{{ $quiz->created_at }}</td>
                                        <td>{{ $quiz->updated_at }}</td>
                                        <td>
                                            <a href="{{ route('admin.question.create', $quiz->id) }}"
                                                class="btn btn-success btn-xs"><i class="fa fa-plus"></i></a>
                                            <a href="{{ route('admin.quiz.edit', $quiz->id) }}" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.quiz.destroy', $quiz->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa quiz này?')">

                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-danger btn-xs">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>

                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <! --/content-panel -->
                </div><!-- /col-md-12 -->

            </div>
        </section>
        <! --/wrapper -->
    </section><!-- /MAIN CONTENT -->
@endsection
