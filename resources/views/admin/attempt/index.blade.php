@extends('admin.layouts.app')
@section('content')
    <section id="main-content">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i>Attempt</h3>

            <div class="row mt">
                <div class="col-md-12 mt">
                    <div class="content-panel">
                        <table class="table table-hover">
                            <h4><i class="fa fa-angle-right"></i>Danh sách Attempt</h4>
                            <hr>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User_Id</th>
                                    <th>Quiz_Id</th>
                                    <th>Score</th>
                                    <th>Create_At</th>
                                    <th>Update_At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attempts as $attempt)
                                    <tr>
                                        <td>{{ $attempt->id }}</td>
                                        <td>{{ $attempt->user_id }}</td>
                                        <td>{{ $attempt->quiz_id }}</td>
                                        <td>{{ $attempt->score }}</td>
                                        <td>{{ $attempt->created_at }}</td>
                                        <td>{{ $attempt->updated_at }}</td>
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
