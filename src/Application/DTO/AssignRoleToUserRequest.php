<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\DTO;

use DateTimeInterface;

/**
 * Request DTO for assigning role to user use case
 * 
 * Encapsulates the data required to assign a role to a user
 * including optional assignment metadata.
 */
final class AssignRoleToUserRequest
{
    public function __construct(
        public readonly string $userId,
        public readonly string $roleId,
        public readonly ?string $assignedBy = null,
        public readonly ?DateTimeInterface $expiresAt = null,
    ) {
    }
} 