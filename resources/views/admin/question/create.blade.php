@extends('admin.layouts.app')

@section('content')
    <section id="main-content">
        <section class="wrapper">

            <h3><i class="fa fa-angle-right"></i> Thêm Question</h3>

            <div class="row mt">
                <div class="col-md-12">

                    <div class="content-panel"
                        style="background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 5px rgba(0,0,0,0.05);margin:0 15px;">

                        <form action="{{ route('admin.question.store', $quiz_id) }}" method="POST">
                            @csrf

                            <div id="questions">

                                <div class="question-block" style="border:1px solid #ddd;padding:15px;margin-bottom:10px;">

                                    <input type="text" name="questions[0][text]" placeholder="Question 1"
                                        class="form-control">

                                    <br>

                                    <input type="text" name="questions[0][answers][0]" placeholder="Answer A"
                                        class="form-control">
                                    <input type="text" name="questions[0][answers][1]" placeholder="Answer B"
                                        class="form-control">
                                    <input type="text" name="questions[0][answers][2]" placeholder="Answer C"
                                        class="form-control">
                                    <input type="text" name="questions[0][answers][3]" placeholder="Answer D"
                                        class="form-control">

                                    <br>

                                    <select name="questions[0][correct]" class="form-control">
                                        <option value="0">Correct A</option>
                                        <option value="1">Correct B</option>
                                        <option value="2">Correct C</option>
                                        <option value="3">Correct D</option>
                                    </select>

                                    <br>

                                    <button type="button" onclick="removeQuestion(this)" class="btn btn-danger">
                                        Xóa câu hỏi
                                    </button>

                                </div>

                            </div>

                            <br>

                            <button type="button" onclick="addQuestion()" class="btn btn-primary">
                                + Thêm câu hỏi
                            </button>

                            <button type="submit" class="btn btn-success">
                                Lưu Quiz
                            </button>

                        </form>
                    </div>
                </div>
            </div>

        </section>
    </section>
    <script>
        let qIndex = 1;

        function addQuestion() {

            let html = `
<div class="question-block" style="border:1px solid #ddd;padding:15px;margin-bottom:10px;">

<input type="text" name="questions[${qIndex}][text]" placeholder="Question ${qIndex}" class="form-control">

<br>

<input type="text" name="questions[${qIndex}][answers][0]" placeholder="Answer A" class="form-control">
<input type="text" name="questions[${qIndex}][answers][1]" placeholder="Answer B" class="form-control">
<input type="text" name="questions[${qIndex}][answers][2]" placeholder="Answer C" class="form-control">
<input type="text" name="questions[${qIndex}][answers][3]" placeholder="Answer D" class="form-control">

<br>

<select name="questions[${qIndex}][correct]" class="form-control">
<option value="0">Correct A</option>
<option value="1">Correct B</option>
<option value="2">Correct C</option>
<option value="3">Correct D</option>
</select>

<br>

<button type="button" onclick="removeQuestion(this)" class="btn btn-danger">
Xóa câu hỏi
</button>

</div>
`;

            document.getElementById("questions").insertAdjacentHTML("beforeend", html);

            qIndex++;

        }

        function removeQuestion(button) {

            button.closest(".question-block").remove();

        }
    </script>
@endsection
