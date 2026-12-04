<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

class User extends Model implements IIdentity
{
    protected static ?string $tableName = "users";
    protected static ?string $primaryKey = "user_id";
    protected ?int $user_id = null;
    protected ?string $username = null;
    protected ?string $password = null;
    protected ?string $role = null;

    public function getId(): ?int
    {
        return $this->user_id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $passwordHash): void
    {
        $this->password = $passwordHash;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getName(): string
    {
        return $this->username ?? '';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
