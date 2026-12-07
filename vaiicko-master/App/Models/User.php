<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

class User extends Model implements IIdentity
{
    protected static ?string $tableName = 'users';
    protected static ?array $fillable = ['username', 'passwordHash', 'role'];

    public ?int $id = null;
    public ?string $username = null;
    public ?string $passwordHash = null;
    public ?string $role = 'user';

    public function getName(): string
    {
        return $this->username ?? '';
    }

    public function getId(): int
    {
        return (int) $this->id;
    }
}
