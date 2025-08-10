<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Shared\Exceptions;

/**
 * Exception thrown when permission is denied
 */
class PermissionDeniedException extends DomainException
{
    public static function forUser(string $userId, string $permission): self
    {
        return new self("Permission denied for user {$userId}: {$permission}");
    }

    public static function forAction(string $userId, string $resource, string $action): self
    {
        return new self("Permission denied for user {$userId} to perform '{$action}' on '{$resource}'");
    }
} 