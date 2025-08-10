<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Shared\Exceptions;

/**
 * Exception thrown when a role is not found
 */
class RoleNotFoundException extends DomainException
{
    public static function withId(string $roleId): self
    {
        return new self("Role not found with ID: {$roleId}");
    }

    public static function withName(string $roleName, ?string $organizationId = null): self
    {
        $orgInfo = $organizationId ? " in organization {$organizationId}" : '';
        return new self("Role not found with name: {$roleName}{$orgInfo}");
    }
} 