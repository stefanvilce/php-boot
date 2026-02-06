<?php
namespace app\Controller;

use app\Service\UserService;

class UserController
{
    private UserService $userService;
    
    public function __construct()
    {
        $this->userService = new UserService();
    }
    
    public function index(): void
    {
        $users = $this->userService->getAllUsers();
        
        require __DIR__ . '/../View/users.php';
    }
}
