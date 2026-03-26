<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::middleware('guest')->group(function() {

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


/*------------- ROLE ADMIN -------------- */
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::delete('/users/{id}/delete', [UserController::class, 'destroy']);

    // projects (CRUD full)
    Route::apiResource('projects', ProjectController::class);
});

/*------------- ROLE MANAGER -------------- */
Route::middleware(['auth:sanctum', 'role:manager'])->group(function () {

    // projects 
    Route::get('/my-projects', [ProjectController::class, 'myProjects']);
    Route::get('/projects/{id}', [ProjectController::class, 'show']);
    Route::put('/projects/{id}/edit', [ProjectController::class, 'update']);

    // tasks (CRUD)
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{id}/edit', [TaskController::class, 'update']);
    Route::delete('/tasks/{id}/delete', [TaskController::class, 'destroy']);
});


/*------------- ROLE EMPLOYEE -------------- */
Route::middleware(['auth:sanctum', 'role:employee'])->group(function () {

    Route::get('/my-projects', [ProjectController::class, 'myProjects']);
    Route::get('/my-tasks', [TaskController::class, 'myTasks']);
});


/* -----------    OPTIONAL     ----------- */
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/* **********  FIRST  OLD   ROUTE  **********   /*

Route::get('/projects', [ProjectController::class, 'index']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);
Route::get('/projects/{id}/edit', [ProjectController::class, 'edit']);
Route::put('/projects/{id}/edit', [ProjectController::class, 'update']);
Route::delete('/projects/{id}/delete', [ProjectController::class, 'destroy']);

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::get('/users/{id}/edit', [UserController::class, 'edit']);
Route::put('/users/{id}/edit', [UserController::class, 'update']);
Route::delete('/users/{id}/delete', [UserController::class, 'destroy']);

Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/tasks/{id}', [TaskController::class, 'show']);
Route::get('/tasks/{id}/edit', [TaskController::class, 'edit']);
Route::put('/tasks/{id}/edit', [TaskController::class, 'update']);
Route::delete('/tasks/{id}/delete', [TaskController::class, 'destroy']);


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'inedx']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::delete('/users/{id}/delete', [UserController::class, 'destroy']);
    Route::resource('/projects', [ProjectController::class]);
    Route::resource('/tasks', [TaskController::class]);
});

Route::middleware(['auth:sanctum', 'role:manager'])->group(function () {
    Route::get('/projects/{id}', [ProjectController::class, 'show']);
    Route::resource('/tasks', [TaskController::class]);
});

Route::middleware(['auth:sanctum', 'role:employee'])->group(function() {
    Route::get('/tasks/{id}', [TaskController::class, 'show']);
});




*/