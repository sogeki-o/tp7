<?php
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\AdminAuthController;

// Route::get('/', [EmployeeController::class, 'index'])->name('employees.index');
// Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');

//_________________Auth Utilisateurs (User/Admin)________________________
Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register',[AuthController::class, 'register']);

//_________________ex2 Articles (protégées par auth)____________________
Route::middleware('auth')->group(function () {
    // Accessible à tous les utilisateurs connectés
    Route::get('/articles',          [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/{id}',     [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/articles/search/form', [ArticleController::class, 'search'])->name('articles.search.form');
    Route::post('/articles/search',  [ArticleController::class, 'find'])->name('articles.search');

    // Accessible aux administrateurs uniquement
    Route::middleware('admin')->group(function () {
        Route::get('/articles/create',          [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles',                [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{id}/edit',       [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{id}',            [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{id}',         [ArticleController::class, 'destroy'])->name('articles.destroy');
    });
});

//_________________Auth Client__________________________________________
Route::prefix('client')->name('client.')->group(function () {
    Route::get('/login',  [ClientAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [ClientAuthController::class, 'login']);
    Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:client')->group(function () {
        Route::get('/dashboard', [ClientAuthController::class, 'dashboard'])->name('dashboard');
    });
});

//_________________Auth Admin___________________________________________
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
    });
});

