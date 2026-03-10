<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
  public function index()
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $questions = Question::all();
    return view('admin.question.index', compact('questions'));
  }
  public function create($quiz_id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }
    return view('admin.question.create', compact('quiz_id'));
  }

  public function store(Request $request, $quiz_id)
  {

    foreach ($request->questions as $q) {

      $question = Question::create([
        'quiz_id' => $quiz_id,
        'question_text' => $q['text']
      ]);

      foreach ($q['answers'] as $key => $answer) {

        Answer::create([
          'question_id' => $question->id,
          'answer_text' => $answer,
          'is_correct' => $key == $q['correct'] ? 1 : 0
        ]);

      }
    }
    return redirect()->route('admin.quiz.index');
  }
  public function edit($id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $question = Question::with('answers')->findOrFail($id);

    return view('admin.question.edit', compact('question'));
  }
  public function update(Request $request, $id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $question = Question::findOrFail($id);

    $question->update([
      'question_text' => $request->question_text
    ]);

    foreach ($question->answers as $index => $answer) {

      $answer->update([
        'answer_text' => $request->answers[$index],
        'is_correct' => ($request->correct == $index) ? 1 : 0
      ]);
    }

    return redirect()->route('admin.quiz.index')
      ->with('success', 'Cập nhật câu hỏi thành công');
  }
  public function destroy($id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $question = Question::findOrFail($id);

    $question->answers()->delete();

    $question->delete();

    return back()->with('success', 'Xóa câu hỏi thành công');
  }
}
