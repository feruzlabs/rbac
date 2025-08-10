<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\DTO;

/**
 * Request DTO for creating role use case
 * 
 * Encapsulates the data required to create a new role
 * in the RBAC system.
 */
final class CreateRoleRequest
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $organizationId = null,
        public readonly ?string $description = null,
        public readonly bool $isBuiltin = false,
    ) {
    }
} 