<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Service;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\Repository\PermissionRepositoryInterface;
use Feruzlabs\Rbac\Domain\Repository\RoleRepositoryInterface;
use Feruzlabs\Rbac\Domain\Repository\UserRepositoryInterface;
use Feruzlabs\Rbac\Domain\ValueObject\GroupId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;

/**
 * RBAC Domain Service
 * 
 * Contains core business logic for role-based access control operations.
 * Handles role assignments, permission grants, and business rule enforcement.
 */
class RbacService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly RoleRepositoryInterface $roleRepository,
        private readonly PermissionRepositoryInterface $permissionRepository,
        private readonly UserRoleAssignmentServiceInterface $userRoleService,
        private readonly GroupRoleAssignmentServiceInterface $groupRoleService,
    ) {
    }

    /**
     * Assign role to user
     */
    public function assignRoleToUser(
        UserId $userId,
        RoleId $roleId,
        ?UserId $assignedBy = null,
        ?DateTimeInterface $expiresAt = null
    ): void {
        $user = $this->userRepository->findById($userId);
        if ($user === null) {
            throw new DomainException("User not found: {$userId}");
        }

        $role = $this->roleRepository->findById($roleId);
        if ($role === null) {
            throw new DomainException("Role not found: {$roleId}");
        }

        if (!$user->isActive()) {
            throw new DomainException("Cannot assign role to inactive user");
        }

        $this->userRoleService->assignRole($userId, $roleId, $assignedBy, $expiresAt);
    }

    /**
     * Revoke role from user
     */
    public function revokeRoleFromUser(UserId $userId, RoleId $roleId): void
    {
        $user = $this->userRepository->findById($userId);
        if ($user === null) {
            throw new DomainException("User not found: {$userId}");
        }

        $this->userRoleService->revokeRole($userId, $roleId);
    }

    /**
     * Assign role to group
     */
    public function assignRoleToGroup(GroupId $groupId, RoleId $roleId): void
    {
        $role = $this->roleRepository->findById($roleId);
        if ($role === null) {
            throw new DomainException("Role not found: {$roleId}");
        }

        $this->groupRoleService->assignRole($groupId, $roleId);
    }

    /**
     * Revoke role from group
     */
    public function revokeRoleFromGroup(GroupId $groupId, RoleId $roleId): void
    {
        $this->groupRoleService->revokeRole($groupId, $roleId);
    }

    /**
     * Check if user has effective role (direct or through groups)
     */
    public function userHasRole(UserId $userId, RoleId $roleId): bool
    {
        $userRoles = $this->roleRepository->findEffectiveRolesByUserId($userId);
        
        foreach ($userRoles as $role) {
            if ($role->id->equals($roleId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get all effective roles for user
     * 
     * @return RoleId[]
     */
    public function getUserRoles(UserId $userId): array
    {
        $roles = $this->roleRepository->findEffectiveRolesByUserId($userId);
        
        return array_map(
            fn($role) => $role->id,
            $roles
        );
    }

    /**
     * Check if role assignment would create circular dependency
     */
    public function wouldCreateCircularDependency(RoleId $parentRoleId, RoleId $childRoleId): bool
    {
        // Check if childRole is already a parent of parentRole
        $parentRoles = $this->roleRepository->findParentRoles($parentRoleId);
        
        foreach ($parentRoles as $role) {
            if ($role->id->equals($childRoleId)) {
                return true;
            }
            
            // Recursively check parent hierarchy
            if ($this->wouldCreateCircularDependency($role->id, $childRoleId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Validate role assignment business rules
     */
    public function validateRoleAssignment(UserId $userId, RoleId $roleId): void
    {
        $user = $this->userRepository->findById($userId);
        if ($user === null) {
            throw new DomainException("User not found");
        }

        $role = $this->roleRepository->findById($roleId);
        if ($role === null) {
            throw new DomainException("Role not found");
        }

        if (!$user->isActive()) {
            throw new DomainException("Cannot assign role to inactive user");
        }

        // Add more business rules as needed
        // e.g., check organization membership, role conflicts, etc.
    }
} 