<?php
namespace app\Service;

use App\Repository\UserRepository;
use App\Database\Database;


class UserService
{
    private UserRepository $repo;
    
    public function __construct()
    {
        $db = Database::getConnection();
        $this->repo = new UserRepository($db);
    }
    
    public function getAllUsers(): array
    {
        return $this->repo->findAll();
    }
    
    public function getUserById(int $id): array
    {
        $user = $this->repo->findById($id);
        
        if (!$user) {
            return [];
        }
        
        return [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
        ];
    }
}
