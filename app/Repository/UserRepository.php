<?php
namespace App\Repository;

use DateTime;
use PDO;
use App\Model\User;



class UserRepository
{
    private PDO $pdo;
    
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    
    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM users WHERE id = :id'
            );
        $stmt->execute(['id' => $id]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$row) {
            return null;
        }
        
        return $this->mapRowToUser($row);
    }
    
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM users');
        
        $users = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = $this->mapRowToUser($row);
        }
        
        return $users;
    }
    
    private function mapRowToUser(array $row): User
    {
        return new User(
            (int)$row['id'],
            $row['email'],
            $row['name'],
            new DateTime($row['created_at'])
            );
    }
}
