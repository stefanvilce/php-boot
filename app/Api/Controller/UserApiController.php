<?php
namespace App\Api\Controller;

use app\Service\UserService;


class UserApiController
{
    private UserService $userService;
    
    public function __construct()
    {
        $this->userService = new UserService();
    }
    
    
    /**
     * GET /api/users
     */
    public function index(): void
    {
        $users = $this->userService->getAllUsers();        
        $this->sendJson($users);
    }
    
    
    /**
     * GET /api/users/{id}
     */
    public function show(int $id): void
    {
        $user = $this->userService->getUserById($id);        
        if (!$user) {
            $this->sendJson(['error' => 'User not found'], 404);
            return;
        }
        
        $this->sendJson($user);
    }
    
    
    /**
     * Funcție helper pentru JSON response
     */
    private function sendJson(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    
    /**
     * Funcție helper pentru Route (ca să poți face call direct)
     */
    public function handle(): void
    {
        $uri = $_SERVER['REQUEST_URI'];
        
        if (preg_match('#/api/users/?$#', $uri)) {
            $this->index();
        } elseif (preg_match('#/api/users/([0-9]+)#', $uri, $matches)) {
            $this->show((int)$matches[1]);
        } else {
            $this->sendJson(['error' => 'Not found'], 404);
        }
    }
}