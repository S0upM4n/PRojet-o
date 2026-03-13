<?php

use Morainstein\Mvc\Controllers\RoomController;
use Morainstein\Mvc\Controllers\UserController;
use Morainstein\Mvc\RouteHandler\Router;


Router::get('/usuario', UserController::class, 'index');
Router::get('/usuario/create', UserController::class, 'create');
Router::get('/', UserController::class, 'index');
Router::get('/logout', UserController::class, 'logout');

Router::post('/usuario', UserController::class, 'store');
Router::post('/cadastro', UserController::class, 'store');
Router::post('/login', UserController::class, 'login');
Router::post('/Create', RoomController::class, 'createSala');
Router::post('/Find', RoomController::class, 'findSala');
Router::post('/sala', RoomController::class, 'sala');
Router::get('/sala', RoomController::class, 'sala');
Router::get('/dashboard', UserController::class, 'redirectToDashboard');
