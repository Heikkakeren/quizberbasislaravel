<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Show a quiz (start page before taking)
     */
    public function show(Quiz $quiz)
    {
        $quiz->load('category', 'questions.answers');

        if (!$quiz->is_active) {
            return redirect()->route('dashboard')->with('error', 'Quiz ini belum tersedia.');
        }

        $previousResult = QuizResult::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        return view('quizzes.show', compact('quiz', 'previousResult'));
    }

    /**
     * Start the quiz — redirect to first question
     */
    public function start(Quiz $quiz)
    {
        $quiz->load('questions.answers');

        if (!$quiz->is_active) {
            return redirect()->route('dashboard')->with('error', 'Quiz ini belum tersedia.');
        }

        if ($quiz->questions->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Quiz ini belum memiliki soal.');
        }

        $firstQuestion = $quiz->questions->sortBy('order')->first();

        return redirect()->route('quizzes.question', [
            'quiz' => $quiz->id,
            'question' => $firstQuestion->id
        ]);
    }

    /**
     * Show a specific question
     */
    public function question(Quiz $quiz, Question $question, Request $request)
    {
        $quiz->load('questions.answers');
        $question->load('answers');

        // Validate question belongs to quiz
        if ($question->quiz_id !== $quiz->id) {
            abort(404);
        }

        $questions = $quiz->questions->sortBy('order')->values();
        $currentIndex = $questions->search(function ($q) use ($question) {
            return $q->id === $question->id;
        });

        $totalQuestions = $questions->count();
        $progress = (($currentIndex + 1) / $totalQuestions) * 100;

        // Get saved answers from session
        $savedAnswers = $request->session()->get("quiz_{$quiz->id}_answers", []);

        return view('quizzes.question', compact(
            'quiz',
            'question',
            'questions',
            'currentIndex',
            'totalQuestions',
            'progress',
            'savedAnswers'
        ));
    }

    /**
     * Save answer for a question
     */
    public function saveAnswer(Request $request, Quiz $quiz, Question $question)
    {
        $request->validate([
            'answer_id' => 'required|exists:answers,id',
        ]);

        // Validate answer belongs to question
        $answer = Answer::where('id', $request->answer_id)
            ->where('question_id', $question->id)
            ->firstOrFail();

        $answers = $request->session()->get("quiz_{$quiz->id}_answers", []);
        $answers[$question->id] = $request->answer_id;
        $request->session()->put("quiz_{$quiz->id}_answers", $answers);

        return response()->json(['success' => true]);
    }

    /**
     * Submit the quiz and show results
     */
    public function submit(Quiz $quiz, Request $request)
    {
        $quiz->load('questions.answers');

        $answers = $request->session()->get("quiz_{$quiz->id}_answers", []);
        $totalQuestions = $quiz->questions->count();

        if (count($answers) === 0) {
            return redirect()->route('quizzes.show', $quiz)->with('error', 'Jawab minimal 1 soal sebelum mengirim quiz!');
        }

        // Optimize: Get all answers in one query to avoid N+1 problem
        $selectedAnswers = Answer::whereIn('id', array_values($answers))->get()->keyBy('id');

        $correctCount = 0;
        foreach ($quiz->questions as $question) {
            if (isset($answers[$question->id])) {
                $selectedAnswer = $selectedAnswers->get($answers[$question->id]);
                if ($selectedAnswer && $selectedAnswer->is_correct) {
                    $correctCount++;
                }
            }
        }

        $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;
        $isPassed = $score >= $quiz->pass_score;

        // Save result
        $result = QuizResult::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
            'correct_answers' => $correctCount,
            'total_questions' => $totalQuestions,
            'is_passed' => $isPassed,
            'completed_at' => now(),
        ]);

        // Clear session
        $request->session()->forget("quiz_{$quiz->id}_answers");

        return redirect()->route('quizzes.result', $quiz->id);
    }

    /**
     * Show quiz result
     */
    public function result(Quiz $quiz)
    {
        $result = QuizResult::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->firstOrFail();

        $quiz->load('category');

        return view('quizzes.result', compact('quiz', 'result'));
    }
}
