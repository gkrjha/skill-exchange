<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Profile
    Route::get('/profile/setup', [ProfileController::class, 'setup']);
    Route::post('/profile/setup', [ProfileController::class, 'saveSetup']);
    Route::get('/profile', [ProfileController::class, 'edit']);
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::get('/profile/{id}', [ProfileController::class, 'show']);
    
    // Skills
    Route::get('/skills', [SkillController::class, 'index']);
    Route::get('/skills/{slug}', [SkillController::class, 'show']);
    Route::get('/skills/manage', [SkillController::class, 'manage']);
    Route::post('/skills/manage', [SkillController::class, 'updateSkills']);
    Route::post('/skills/quick-add', [SkillController::class, 'quickAdd'])->name('skills.quick-add');
    
    // Exchanges
    Route::get('/exchanges', [ExchangeController::class, 'index']);
    Route::get('/exchanges/create/{userId}', [ExchangeController::class, 'create']);
    Route::post('/exchanges', [ExchangeController::class, 'store']);
    Route::get('/exchanges/{id}', [ExchangeController::class, 'show']);
    Route::post('/exchanges/{id}/status', [ExchangeController::class, 'updateStatus']);
    Route::post('/exchanges/{id}/complete', [ExchangeController::class, 'complete']);
    
    // Reviews
    Route::get('/exchanges/{id}/review', [ReviewController::class, 'create']);
    Route::post('/exchanges/{id}/review', [ReviewController::class, 'store']);
    
    // Chat
    Route::get('/chat', [ChatController::class, 'index']);
    Route::get('/chat/{id}', [ChatController::class, 'show']);
    Route::post('/chat/message', [ChatController::class, 'storeMessage']);
    Route::get('/chat/start/{userId}', [ChatController::class, 'startConversation']);
    Route::get('/chat/{id}/messages', [ChatController::class, 'getMessages']);
    
    // Notifications
    Route::get('/notifications', function () {
        return view('notifications.index');
    });
    
    Route::get('/notifications/unread', function () {
        return response()->json([
            'count' => auth()->user()->unreadNotifications()->count(),
            'notifications' => auth()->user()->unreadNotifications()->latest()->limit(5)->get()
        ]);
    });
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::post('/users/{id}/status', [AdminController::class, 'updateUserStatus']);
    Route::get('/skills', [AdminController::class, 'skills']);
    Route::post('/skills', [AdminController::class, 'createSkill']);
    Route::post('/skills/{id}', [AdminController::class, 'updateSkill']);
    Route::get('/badges', [AdminController::class, 'badges']);
    Route::post('/badges', [AdminController::class, 'createBadge']);
    Route::get('/analytics', [AdminController::class, 'analytics']);
});