<?php
namespace App\Http\Controllers;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
class QuizController extends Controller
{

  public function index()
  {
    if (!Auth::check()) {
      return redirect('/login');
    }
    $quizzes = Quiz::all();

    return view('quiz.index', compact('quizzes'));
  }

  public function show($id)
  {
    if (!Auth::check()) {
      return redirect('/login');
    }
    $quiz = Quiz::findOrFail($id);

    $questions = Question::with('answers')
      ->where('quiz_id', $id)
      ->get();

    return view('quiz.show', compact('quiz', 'questions'));
  }

  public function submit(Request $request, $id)
  {
    $answers = $request->answers ?? [];

    $score = 0;
    $total = count($answers);

    foreach ($answers as $question_id => $answer_id) {

      $answer = Answer::find($answer_id);

      if ($answer && $answer->is_correct) {
        $score++;
      }
    }

    // lưu attempt
    $attempt = Attempt::create([
      'user_id' => Auth::id(),
      'quiz_id' => $id,
      'score' => $score
    ]);

    // lưu từng câu trả lời
    foreach ($answers as $question_id => $answer_id) {

      AttemptAnswer::create([
        'attempt_id' => $attempt->id,
        'question_id' => $question_id,
        'answer_id' => $answer_id
      ]);
    }

    return view('attempt.result', [
      'score' => $score,
      'total' => $total,
      'quiz_id' => $id
    ]);
  }

}
