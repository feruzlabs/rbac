<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Infrastructure\Persistence\InMemory;

use Feruzlabs\Rbac\Domain\Entity\Permission;
use Feruzlabs\Rbac\Domain\Repository\PermissionRepositoryInterface;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * In-memory implementation of PermissionRepositoryInterface
 * 
 * Provides a simple in-memory storage for Permission entities
 * including role-permission mappings and user permission resolution.
 */
class InMemoryPermissionRepository implements PermissionRepositoryInterface
{
    /**
     * @var array<string, Permission>
     */
    private array $permissions = [];

    /**
     * @var array<string, array<string, array{allow: bool, created_at: \DateTimeInterface}>>
     */
    private array $rolePermissions = [];

    public function __construct(
        private readonly InMemoryRoleRepository $roleRepository,
    ) {
    }

    public function save(Permission $permission): void
    {
        $this->permissions[$permission->id->toString()] = $permission;
    }

    public function findById(PermissionId $id): ?Permission
    {
        return $this->permissions[$id->toString()] ?? null;
    }

    public function findByResourceAndAction(ResourceId $resourceId, ActionId $actionId): ?Permission
    {
        foreach ($this->permissions as $permission) {
            if ($permission->resourceId->equals($resourceId) && 
                $permission->actionId->equals($actionId)) {
                return $permission;
            }
        }
        return null;
    }

    public function findPermissionsByRoleId(RoleId $roleId): array
    {
        $roleIdStr = $roleId->toString();
        $permissionIds = array_keys($this->rolePermissions[$roleIdStr] ?? []);
        
        $permissions = [];
        foreach ($permissionIds as $permissionId) {
            $permission = $this->findById(PermissionId::fromString($permissionId));
            if ($permission !== null) {
                $permissions[] = $permission;
            }
        }
        
        return $permissions;
    }

    public function findEffectivePermissionsByUserId(UserId $userId): array
    {
        $permissions = [];
        $userRoles = $this->roleRepository->findEffectiveRolesByUserId($userId);
        
        foreach ($userRoles as $role) {
            $rolePermissions = $this->findPermissionsByRoleId($role->id);
            foreach ($rolePermissions as $permission) {
                $permissions[$permission->id->toString()] = $permission;
            }
        }
        
        return array_values($permissions);
    }

    public function findByResource(ResourceId $resourceId): array
    {
        return array_filter(
            $this->permissions,
            fn(Permission $permission) => $permission->resourceId->equals($resourceId)
        );
    }

    public function findByAction(ActionId $actionId): array
    {
        return array_filter(
            $this->permissions,
            fn(Permission $permission) => $permission->actionId->equals($actionId)
        );
    }

    public function findByNamePattern(string $pattern): array
    {
        $pattern = strtolower($pattern);
        
        return array_filter(
            $this->permissions,
            fn(Permission $permission) => str_contains(strtolower($permission->name), $pattern)
        );
    }

    public function userHasPermission(UserId $userId, PermissionId $permissionId): bool
    {
        $userRoles = $this->roleRepository->findEffectiveRolesByUserId($userId);
        
        foreach ($userRoles as $role) {
            $roleIdStr = $role->id->toString();
            $permissionIdStr = $permissionId->toString();
            
            if (isset($this->rolePermissions[$roleIdStr][$permissionIdStr])) {
                $assignment = $this->rolePermissions[$roleIdStr][$permissionIdStr];
                if ($assignment['allow']) {
                    return true;
                }
            }
        }
        
        return false;
    }

    public function userHasResourceActionPermission(UserId $userId, ResourceId $resourceId, ActionId $actionId): bool
    {
        $permission = $this->findByResourceAndAction($resourceId, $actionId);
        
        if ($permission === null) {
            return false;
        }
        
        return $this->userHasPermission($userId, $permission->id);
    }

    public function permissionExistsForResourceAction(ResourceId $resourceId, ActionId $actionId): bool
    {
        return $this->findByResourceAndAction($resourceId, $actionId) !== null;
    }

    public function deleteById(PermissionId $id): void
    {
        $permissionIdStr = $id->toString();
        unset($this->permissions[$permissionIdStr]);
        
        // Remove from role-permission mappings
        foreach ($this->rolePermissions as $roleId => $permissions) {
            unset($this->rolePermissions[$roleId][$permissionIdStr]);
        }
    }

    public function count(): int
    {
        return count($this->permissions);
    }

    // Helper methods for testing and managing role-permission assignments

    public function assignPermissionToRole(RoleId $roleId, PermissionId $permissionId, bool $allow = true): void
    {
        $roleIdStr = $roleId->toString();
        $permissionIdStr = $permissionId->toString();
        
        $this->rolePermissions[$roleIdStr][$permissionIdStr] = [
            'allow' => $allow,
            'created_at' => new \DateTimeImmutable(),
        ];
    }

    public function revokePermissionFromRole(RoleId $roleId, PermissionId $permissionId): void
    {
        $roleIdStr = $roleId->toString();
        $permissionIdStr = $permissionId->toString();
        
        unset($this->rolePermissions[$roleIdStr][$permissionIdStr]);
    }

    public function clear(): void
    {
        $this->permissions = [];
        $this->rolePermissions = [];
    }

    /**
     * Get all permissions (for testing)
     * 
     * @return Permission[]
     */
    public function getAll(): array
    {
        return array_values($this->permissions);
    }
} 