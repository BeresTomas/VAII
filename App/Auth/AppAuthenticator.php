<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class AppAuthenticator
 * Logs in users from the database table `users`. The password is checked against the hash saved in the database.
 *
 * @package App\Auth
 */
class AppAuthenticator extends SessionAuthenticator
{
    /**
     * Returns the user if the login exists and the password is correct, otherwise null.
     *
     * @param string $username
     * @param string $password
     * @return IIdentity|null
     * @throws \Exception
     */
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('`login` = ?', [$username]);
        if (count($users) == 1 && password_verify($password, $users[0]->getPassword())) {
            return $users[0];
        }
        return null;
    }
}
