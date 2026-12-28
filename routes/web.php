<?php
namespace App\Http\Controllers;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function (){
    Route::get('/category' , [CategoryController::class ,  'index'])->name('restuarant.index');
    Route::get('/category/{id}' , [CategoryController::class , 'show'])->name('restuarant.show'); // donee
    Route::get('/category/create' , [CategoryController::class , 'create'])->name('restuarant.create'); // donee
    Route::post('/category/store' , [CategoryController::class , 'store'])->name('restuarant.store'); // donee
    Route::get('/category/edit/{id}' , [CategoryController::class , 'edit'])->name('restuarant.edit'); // donee
    Route::patch('/category/update/{id}' , [CategoryController::class , 'update'])->name('restuarant.update'); // donee
    Route::delete('/category/destroy/{id}' , [CategoryController::class , 'destroy'])->name('restuarant.destroy'); // donee

    Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
    Route::post('/meals', [MealController::class, 'store'])->name('meals.store');
    Route::delete('/meals/{id}', [MealController::class, 'destroy'])->name('meals.destroy');

});