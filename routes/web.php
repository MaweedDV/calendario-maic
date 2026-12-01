<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,ActivityController,CollaborationController,InstitutionController,UserController};
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'form'])->name('login');Route::post('/login',[AuthController::class,'login'])->name('login.post');});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/',[DashboardController::class,'index'])->name('dashboard');
 Route::get('/calendario',[ActivityController::class,'calendar'])->name('calendar');
 Route::get('/calendario/eventos',[ActivityController::class,'feed'])->name('calendar.feed');
 Route::resource('activities',ActivityController::class);
 Route::post('activities/{activity}/collaborators',[CollaborationController::class,'attach'])->name('collaborators.attach');
 Route::delete('activities/{activity}/collaborators/{institution}',[CollaborationController::class,'detach'])->name('collaborators.detach');
 Route::post('activities/{activity}/agreements',[CollaborationController::class,'agreement'])->name('agreements.store');
 Route::patch('agreements/{agreement}/complete',[CollaborationController::class,'completeAgreement'])->name('agreements.complete');
 Route::get('institutions',[InstitutionController::class,'index'])->name('institutions.index');
 Route::post('institutions',[InstitutionController::class,'store'])->name('institutions.store');
 Route::get('users',[UserController::class,'index'])->name('users.index');
 Route::post('users',[UserController::class,'store'])->name('users.store');
 Route::patch('users/{user}/toggle',[UserController::class,'toggle'])->name('users.toggle');
 Route::put('profile/password',[UserController::class,'password'])->name('profile.password');
});
