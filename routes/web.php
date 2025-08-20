<?php
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\FileController;

// Define routes
$router->get('/', [HomeController::class, 'index']);
