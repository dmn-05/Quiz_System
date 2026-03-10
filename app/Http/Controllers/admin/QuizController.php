<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
  public function index()
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $quizzes = Quiz::all();
    return view('admin.quiz.index', compact('quizzes'));
  }
  public function create()
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    return view('admin.quiz.create');
  }

  public function store(Request $request)
  {
    // Validate
    $request->validate([
      'title' => 'required|max:255',
      'description' => 'nullable',
      'time_limit' => 'required|integer|min:1'
    ]);

    // Lưu quiz
    $quiz = Quiz::create([
      'title' => $request->title,
      'description' => $request->description,
      'time_limit' => $request->time_limit,
      'created_by' => Auth::id() // id admin
    ]);

    return redirect()->route('admin.question.create', $quiz->id);
  }
  public function edit($id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $quiz = Quiz::findOrFail($id);

    return view('admin.quiz.edit', compact('quiz'));
  }
  public function update(Request $request, $id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $quiz = Quiz::findOrFail($id);

    $quiz->update([
      'title' => $request->title,
      'description' => $request->description,
      'time_limit' => $request->time_limit
    ]);

    return redirect()->route('admin.quiz.index')
      ->with('success', 'Cập nhật quiz thành công');
  }
  public function destroy($id)
  {
    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $quiz = Quiz::findOrFail($id);

    $quiz->delete();

    return redirect()->route('admin.quiz.index')
      ->with('success', 'Xóa quiz thành công');
  }
}
