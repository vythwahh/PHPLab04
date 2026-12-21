<?php
// Đặt '/events/create' TRƯỚC '/events/{id}' để Router không bắt 'create' làm tham số {id}
$router->get('/', [HomeController::class, 'index']);

$router->get('/events', [EventController::class, 'index']);
$router->get('/events/create', [EventController::class, 'create']);
$router->post('/events', [EventController::class, 'store']);
$router->get('/events/{id}', [EventController::class, 'show']);
$router->get('/events/{id}/edit', [EventController::class, 'edit']);
$router->post('/events/{id}', [EventController::class, 'update']);
$router->post('/events/{id}/delete', [EventController::class, 'destroy']);
$router->get('/events/{id}/attendees', [EventController::class, 'attendees']);

$router->post('/events/{id}/register', [RegistrationController::class, 'store']);
$router->get('/my-events', [RegistrationController::class, 'index']);
$router->post('/registrations/{id}/cancel', [RegistrationController::class, 'cancel']);

$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
