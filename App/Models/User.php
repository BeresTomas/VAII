<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Class User
 * One registered user. The ORM maps it to the DB table `users`. After login the framework keeps this object
 * in the session as the identity of the logged-in user.
 *
 * Roles: 'user' manages only own topics and replies, 'moderator' and 'admin' manage all of them,
 * only 'admin' can add topics to the root of the forum.
 *
 * @package App\Models
 */
class User extends Model implements IIdentity
{
    protected ?int $id = null;
    protected ?string $login;
    protected ?string $password;
    protected ?string $role;
    protected ?string $createdAt;
    protected ?string $bio = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(?string $bio): void
    {
        $this->bio = $bio;
    }

    /**
     * Returns the name of the role in Slovak (shown on the profile page).
     *
     * @return string
     */
    public function getRoleName(): string
    {
        if ($this->role == 'admin') {
            return 'Administrátor';
        } elseif ($this->role == 'moderator') {
            return 'Moderátor';
        }
        return 'Používateľ';
    }

    /**
     * The name of the logged-in user (required by IIdentity), it is the login.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->login;
    }

    /**
     * Returns true if the user is an admin.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role == 'admin';
    }

    /**
     * Returns true if the user is a moderator. Admins can do everything that moderators can.
     *
     * @return bool
     */
    public function isModerator(): bool
    {
        return $this->role == 'moderator' || $this->role == 'admin';
    }

    /**
     * Checks if the user can edit and delete a topic or a reply written by $author:
     * moderators and admins can manage everything, other users only their own.
     *
     * @param string $author
     * @return bool
     */
    public function canManage(string $author): bool
    {
        return $this->isModerator() || $this->login === $author;
    }
}
