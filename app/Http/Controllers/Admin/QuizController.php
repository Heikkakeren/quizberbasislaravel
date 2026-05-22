<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Category;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    // ==================== CRUD QUIZ ====================
    
    public function index()
    {
        $quizzes = Quiz::with('category', 'questions')->latest()->get();
        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.quizzes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'difficulty' => 'required|in:easy,medium,hard',
            'duration' => 'required|integer|min:1',
            'pass_score' => 'required|integer|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'nullable|boolean'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('quizzes', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? true : false;

        Quiz::create($data);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil ditambahkan');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load(['category', 'questions.answers', 'results.user']);
        return view('admin.quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz)
    {
        $categories = Category::all();
        return view('admin.quizzes.edit', compact('quiz', 'categories'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'difficulty' => 'required|in:easy,medium,hard',
            'duration' => 'required|integer|min:1',
            'pass_score' => 'required|integer|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'nullable|boolean'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('quizzes', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? true : false;

        $quiz->update($data);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil diperbarui');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return back()->with('success', 'Quiz berhasil dihapus');
    }

    // ==================== KELOLA SOAL ====================
    
    public function questions(Quiz $quiz)
    {
        $quiz->load('questions.answers');
        return view('admin.quizzes.questions', compact('quiz'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question' => 'required|string',
            'answers' => 'required|array|min:2',
            'answers.*.text' => 'required|string',
            'correct_index' => 'required|integer|min:0'
        ]);

        $question = $quiz->questions()->create([
            'question' => $request->question,
            'order' => $quiz->questions()->count() + 1
        ]);

        foreach ($request->answers as $index => $answerData) {
            $question->answers()->create([
                'answer' => $answerData['text'],
                'is_correct' => ($index == $request->correct_index),
                'order' => $index
            ]);
        }

        return back()->with('success', 'Soal berhasil ditambahkan');
    }

    public function updateQuestion(Request $request, Quiz $quiz, Question $question)
    {
        $request->validate([
            'question' => 'required|string',
            'answers' => 'required|array|min:2',
            'answers.*.text' => 'required|string',
            'correct_index' => 'required|integer|min:0'
        ]);

        $question->update(['question' => $request->question]);
        
        // Hapus jawaban lama
        $question->answers()->delete();
        
        // Buat jawaban baru
        foreach ($request->answers as $index => $answerData) {
            $question->answers()->create([
                'answer' => $answerData['text'],
                'is_correct' => ($index == $request->correct_index),
                'order' => $index
            ]);
        }

        return back()->with('success', 'Soal berhasil diperbarui');
    }

    public function destroyQuestion(Quiz $quiz, Question $question)
    {
        $question->delete();
        return back()->with('success', 'Soal berhasil dihapus');
    }

    // ==================== LIHAT HASIL SISWA ====================
    
    public function results(Quiz $quiz)
    {
        $quiz->load('category');
        $results = QuizResult::with('user')
            ->where('quiz_id', $quiz->id)
            ->latest('completed_at')
            ->get();
            
        return view('admin.quizzes.results', compact('quiz', 'results'));
    }

    public function studentResult(Quiz $quiz, $userId)
    {
        $result = QuizResult::with(['user', 'quiz.questions.answers'])
            ->where('quiz_id', $quiz->id)
            ->where('user_id', $userId)
            ->firstOrFail();
            
        return view('admin.quizzes.student-result', compact('result'));
    }
}