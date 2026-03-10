@extends('admin.layouts.app')
@section('content')
    <section id="main-content">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i>Question</h3>

            <div class="row mt">
                <div class="col-md-12 mt">
                    <div class="content-panel">
                        <table class="table table-hover">
                            <h4><i class="fa fa-angle-right"></i>Danh sách Question</h4>
                            <hr>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Quiz_Id</th>
                                    <th>Question_Text</th>
                                    <th>Create_At</th>
                                    <th>Update_At</th>
                                    <th>Delete_At</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($questions as $question)
                                    <tr>
                                        <td>{{ $question->id }}</td>
                                        <td>{{ $question->quiz_id }}</td>
                                        <td>{{ $question->question_text }}</td>
                                        <td>{{ $question->created_at }}</td>
                                        <td>{{ $question->updated_at }}</td>
                                        <td>{{ $question->deleted_at }}</td>
                                        <td>
                                            <a href="{{ route('admin.question.edit', $question->id) }}"
                                                class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.question.destroy', $question->id) }}" method="POST"
                                                style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">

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
