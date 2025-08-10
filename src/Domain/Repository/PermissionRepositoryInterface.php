<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\Permission;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * Repository interface for Permission entity
 * 
 * Defines the contract for permission data persistence operations
 * including permission resolution and authorization queries.
 */
interface PermissionRepositoryInterface
{
    /**
     * Save a permission entity
     */
    public function save(Permission $permission): void;

    /**
     * Find permission by ID
     */
    public function findById(PermissionId $id): ?Permission;

    /**
     * Find permission by resource and action
     */
    public function findByResourceAndAction(ResourceId $resourceId, ActionId $actionId): ?Permission;

    /**
     * Find permissions for role
     * 
     * @return Permission[]
     */
    public function findPermissionsByRoleId(RoleId $roleId): array;

    /**
     * Find permissions for user (direct and through roles/groups)
     * 
     * @return Permission[]
     */
    public function findEffectivePermissionsByUserId(UserId $userId): array;

    /**
     * Find permissions by resource
     * 
     * @return Permission[]
     */
    public function findByResource(ResourceId $resourceId): array;

    /**
     * Find permissions by action
     * 
     * @return Permission[]
     */
    public function findByAction(ActionId $actionId): array;

    /**
     * Find permissions by name pattern
     * 
     * @return Permission[]
     */
    public function findByNamePattern(string $pattern): array;

    /**
     * Check if user has specific permission
     */
    public function userHasPermission(UserId $userId, PermissionId $permissionId): bool;

    /**
     * Check if user has permission for resource-action combination
     */
    public function userHasResourceActionPermission(UserId $userId, ResourceId $resourceId, ActionId $actionId): bool;

    /**
     * Check if permission exists for resource-action combination
     */
    public function permissionExistsForResourceAction(ResourceId $resourceId, ActionId $actionId): bool;

    /**
     * Delete permission by ID
     */
    public function deleteById(PermissionId $id): void;

    /**
     * Get permissions count
     */
    public function count(): int;
} 