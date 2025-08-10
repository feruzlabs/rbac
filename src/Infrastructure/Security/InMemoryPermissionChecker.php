<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Infrastructure\Security;

use Feruzlabs\Rbac\Domain\Repository\PermissionRepositoryInterface;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Contracts\PermissionCheckerInterface;

/**
 * In-memory implementation of PermissionCheckerInterface
 * 
 * Provides permission checking functionality using the
 * permission repository for authorization decisions.
 */
class InMemoryPermissionChecker implements PermissionCheckerInterface
{
    public function __construct(
        private readonly PermissionRepositoryInterface $permissionRepository,
    ) {
    }

    public function userHasPermission(UserId $userId, PermissionId $permissionId): bool
    {
        return $this->permissionRepository->userHasPermission($userId, $permissionId);
    }

    public function userCanPerformAction(UserId $userId, ResourceId $resourceId, ActionId $actionId): bool
    {
        return $this->permissionRepository->userHasResourceActionPermission($userId, $resourceId, $actionId);
    }

    public function userHasPermissionByName(UserId $userId, string $permissionName): bool
    {
        $permissions = $this->permissionRepository->findByNamePattern($permissionName);
        
        if (empty($permissions)) {
            return false;
        }

        foreach ($permissions as $permission) {
            if ($permission->name === $permissionName && 
                $this->permissionRepository->userHasPermission($userId, $permission->id)) {
                return true;
            }
        }

        return false;
    }

    public function getUserPermissions(UserId $userId): array
    {
        $permissions = $this->permissionRepository->findEffectivePermissionsByUserId($userId);
        
        return array_map(
            fn($permission) => $permission->id,
            $permissions
        );
    }

    public function userHasMultiplePermissions(UserId $userId, array $permissionIds): array
    {
        $results = [];
        
        foreach ($permissionIds as $permissionId) {
            $results[$permissionId->toString()] = $this->userHasPermission($userId, $permissionId);
        }
        
        return $results;
    }

    public function userHasAllPermissions(UserId $userId, array $permissionIds): bool
    {
        foreach ($permissionIds as $permissionId) {
            if (!$this->userHasPermission($userId, $permissionId)) {
                return false;
            }
        }
        
        return true;
    }

    public function userHasAnyPermission(UserId $userId, array $permissionIds): bool
    {
        foreach ($permissionIds as $permissionId) {
            if ($this->userHasPermission($userId, $permissionId)) {
                return true;
            }
        }
        
        return false;
    }
} 