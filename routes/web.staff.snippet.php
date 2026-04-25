<?php

use App\Controllers\StaffController;

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
*/

$router->get('/staff', [StaffController::class, 'index']);
$router->get('/staff/create', [StaffController::class, 'create']);
$router->post('/staff/store', [StaffController::class, 'store']);
$router->get('/staff/edit', [StaffController::class, 'edit']);
$router->post('/staff/update', [StaffController::class, 'update']);
$router->get('/staff/show', [StaffController::class, 'show']);
