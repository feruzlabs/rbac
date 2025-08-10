<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\DTO;

/**
 * Response DTO for checking user permission use case
 * 
 * Encapsulates the result of permission check operation.
 */
final class CheckUserPermissionResponse
{
    public function __construct(
        public readonly bool $hasPermission,
        public readonly string $userId,
        public readonly ?string $reason = null,
    ) {
    }

    /**
     * Create positive response
     */
    public static function allowed(string $userId): self
    {
        return new self(
            hasPermission: true,
            userId: $userId,
            reason: 'Permission granted'
        );
    }

    /**
     * Create negative response
     */
    public static function denied(string $userId, string $reason = 'Permission denied'): self
    {
        return new self(
            hasPermission: false,
            userId: $userId,
            reason: $reason
        );
    }
} 