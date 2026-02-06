<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Route;
use App\Api\Controller\UserApiController;

Route::add('/api/users', function () {
    (new UserApiController())->index();
}, 'get');

Route::add('/api/users/([0-9]+)', function ($id) {
    (new UserApiController())->show((int)$id);
}, 'get');
        
Route::pathNotFound(function () {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
});

header('Content-Type: application/json');
Route::run('');