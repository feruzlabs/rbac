<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Shared\Contracts;

use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * Permission checker contract for authorization
 * 
 * Provides the main interface for checking user permissions
 * in the RBAC system. This is the primary service used by
 * application layer for authorization decisions.
 */
interface PermissionCheckerInterface
{
    /**
     * Check if user has a specific permission
     */
    public function userHasPermission(UserId $userId, PermissionId $permissionId): bool;

    /**
     * Check if user can perform action on resource
     */
    public function userCanPerformAction(UserId $userId, ResourceId $resourceId, ActionId $actionId): bool;

    /**
     * Check if user has permission by name
     */
    public function userHasPermissionByName(UserId $userId, string $permissionName): bool;

    /**
     * Get all permissions for user
     * 
     * @return PermissionId[]
     */
    public function getUserPermissions(UserId $userId): array;

    /**
     * Check multiple permissions at once
     * 
     * @param PermissionId[] $permissionIds
     * @return array<string, bool> Permission ID -> has permission
     */
    public function userHasMultiplePermissions(UserId $userId, array $permissionIds): array;

    /**
     * Check if user has all specified permissions
     * 
     * @param PermissionId[] $permissionIds
     */
    public function userHasAllPermissions(UserId $userId, array $permissionIds): bool;

    /**
     * Check if user has any of the specified permissions
     * 
     * @param PermissionId[] $permissionIds
     */
    public function userHasAnyPermission(UserId $userId, array $permissionIds): bool;
} 