<?php
declare(strict_types=1);

namespace App\Models;

class User
{
    private ?int $userId = null;
    private string $firstname = '';
    private string $lastname = '';
    private string $login = '';
    private ?string $password = null; 
    private string $role = 'employee';


    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function getFullName(): string
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setUserId(int|string $userId): void
    {
        $this->userId = (int) $userId;
    }

    public function setFirstname(string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function setLastname(string $lastname): void
    {
        $this->lastname = $lastname;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }
}
