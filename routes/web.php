<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// USER PRODUCT CONTROLLER
use App\Http\Controllers\ProductController as UserProductController;

// USER QUIZ CONTROLLER
use App\Http\Controllers\QuizController as UserQuizController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;


/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| USER (LIHAT PRODUK)
|--------------------------------------------------------------------------
*/

Route::get('/products', [UserProductController::class,'index'])->name('products.index');
Route::get('/products/{product}', [UserProductController::class,'show'])->name('products.show');


/*
|--------------------------------------------------------------------------
| USER QUIZ ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('quizzes')->name('quizzes.')->group(function () {
    Route::get('/{quiz}', [UserQuizController::class, 'show'])->name('show');
    Route::get('/{quiz}/start', [UserQuizController::class, 'start'])->name('start');
    Route::get('/{quiz}/question/{question}', [UserQuizController::class, 'question'])->name('question');
    Route::post('/{quiz}/question/{question}/save', [UserQuizController::class, 'saveAnswer'])->name('save-answer');
    Route::post('/{quiz}/submit', [UserQuizController::class, 'submit'])->name('submit');
    Route::get('/{quiz}/result', [UserQuizController::class, 'result'])->name('result');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD USER LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE USER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class,'destroy'])->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {

    // dashboard admin
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD ADMIN
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('quizzes', AdminQuizController::class);

    // KELOLA SOAL
    Route::get('quizzes/{quiz}/questions', [AdminQuizController::class, 'questions'])
        ->name('quizzes.questions');
    Route::post('quizzes/{quiz}/questions', [AdminQuizController::class, 'storeQuestion'])
        ->name('quizzes.questions.store');
    Route::put('quizzes/{quiz}/questions/{question}', [AdminQuizController::class, 'updateQuestion'])
        ->name('quizzes.questions.update');
    Route::delete('quizzes/{quiz}/questions/{question}', [AdminQuizController::class, 'destroyQuestion'])
        ->name('quizzes.questions.destroy');

    // LIHAT HASIL
    Route::get('quizzes/{quiz}/results', [AdminQuizController::class, 'results'])
        ->name('quizzes.results');
    Route::get('quizzes/{quiz}/results/{user}', [AdminQuizController::class, 'studentResult'])
        ->name('quizzes.student-result');

});

require __DIR__.'/auth.php';
