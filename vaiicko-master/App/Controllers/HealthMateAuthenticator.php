<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class HealthMateAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('username = ?', [$username], null, 1);
        if (!$users) {
            return null;
        }

        $user = $users[0];
        if (!is_string($user->passwordHash) || !password_verify($password, $user->passwordHash)) {
            return null;
        }

        return $user;
    }
}
