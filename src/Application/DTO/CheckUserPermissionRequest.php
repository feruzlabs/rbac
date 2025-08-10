<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\DTO;

/**
 * Request DTO for checking user permission use case
 * 
 * Encapsulates the data required to check if a user
 * has a specific permission or can perform an action.
 */
final class CheckUserPermissionRequest
{
    public function __construct(
        public readonly string $userId,
        public readonly ?string $permissionId = null,
        public readonly ?string $permissionName = null,
        public readonly ?string $resourceId = null,
        public readonly ?string $actionId = null,
    ) {
    }

    /**
     * Check if request is for specific permission by ID
     */
    public function isPermissionIdCheck(): bool
    {
        return $this->permissionId !== null;
    }

    /**
     * Check if request is for permission by name
     */
    public function isPermissionNameCheck(): bool
    {
        return $this->permissionName !== null;
    }

    /**
     * Check if request is for resource-action combination
     */
    public function isResourceActionCheck(): bool
    {
        return $this->resourceId !== null && $this->actionId !== null;
    }
} 