<?php
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\FileController;
// Home
Router::get('/', [HomeController::class, 'index']);
// Auth
Router::get('/login', [AuthController::class, 'showLogin']);
Router::post('/login', [AuthController::class, 'login']);
Router::get('/register', [AuthController::class,
'showRegister']);
Router::post('/register', [AuthController::class, 'register']);
Router::get('/logout', [AuthController::class, 'logout']);
// Files
Router::get('/upload', [FileController::class, 'uploadForm']);
Router::post('/upload', [FileController::class, 'upload']);
// Example dynamic route
Router::get('/user/{id}', [HomeController::class, 'showUser']);