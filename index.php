<?php
// Început front controller
require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Route;
use app\Controller\IndexController;
use app\Controller\UserController;



// Add base route (startpage)
Route::add('/test',function(){
    include('views/index.php');
});


Route::add('/',function(){
    (new IndexController())->index();
});


Route::add('/users',function(){
    (new UserController())->index();
});



// 404
Route::pathNotFound(function ($path) {
    http_response_code(404);
    echo "Page not found: $path";
});
        
// 405
Route::methodNotAllowed(function ($path, $method) {
    http_response_code(405);
    echo "Method $method not allowed for $path";
});



// RUN
Route::run('/');