<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Shared\Exceptions;

/**
 * Exception thrown when a user is not found
 */
class UserNotFoundException extends DomainException
{
    public static function withId(string $userId): self
    {
        return new self("User not found with ID: {$userId}");
    }

    public static function withUsername(string $username): self
    {
        return new self("User not found with username: {$username}");
    }

    public static function withEmail(string $email): self
    {
        return new self("User not found with email: {$email}");
    }
} 