@extends('admin.layouts.app')
@section('content')
    <section id="main-content">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i>User</h3>

            <div class="row mt">
                <div class="col-md-12 mt">
                    <div class="content-panel">
                        <table class="table table-hover">
                            <h4><i class="fa fa-angle-right"></i>Danh sách Quiz</h4>
                            <a href="{{ route('quiz.create') }}"
                                                class="btn btn-success btn-xs" style="margin-left: 20px; height: 30px; font-size: 18px" >Thêm Quiz</a>
                            <hr>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Create_At</th>
                                    <th>Update_At</th>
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
