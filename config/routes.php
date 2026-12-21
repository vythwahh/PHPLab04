<?php
$router->get('/hello', [HelloController::class, 'index']);
$router->get('/hello/{name}', [HelloController::class, 'greet']);
