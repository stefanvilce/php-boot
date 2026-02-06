<?php
namespace App\Model;

use DateTime;


class User{
    private int $id;
    private string $email;
    private string $name;
    private DateTime $createdAt;
    
    public function __construct(
        int $id,
        string $email,
        string $name,
        DateTime $createdAt
        ) {
            $this->id = $id;
            $this->email = $email;
            $this->name = $name;
            $this->createdAt = $createdAt;
    }
    
    // Getters (fără setters, dacă nu modifici obiectul)
    public function getId(): int
    {
        return $this->id;
    }
    
    public function getEmail(): string
    {
        return $this->email;
    }
    
    public function getName(): string
    {
        return $this->name;
    }
    
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

}