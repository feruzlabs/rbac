<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Service;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * User role assignment service interface
 * 
 * Handles the assignment and management of roles to users.
 */
interface UserRoleAssignmentServiceInterface
{
    /**
     * Assign role to user
     */
    public function assignRole(
        UserId $userId,
        RoleId $roleId,
        ?UserId $assignedBy = null,
        ?DateTimeInterface $expiresAt = null
    ): void;

    /**
     * Revoke role from user
     */
    public function revokeRole(UserId $userId, RoleId $roleId): void;

    /**
     * Check if user has role assigned (direct assignment)
     */
    public function userHasDirectRole(UserId $userId, RoleId $roleId): bool;

    /**
     * Get all directly assigned roles for user
     * 
     * @return RoleId[]
     */
    public function getDirectUserRoles(UserId $userId): array;

    /**
     * Check if role assignment exists
     */
    public function roleAssignmentExists(UserId $userId, RoleId $roleId): bool;

    /**
     * Remove all role assignments for user
     */
    public function removeAllUserRoles(UserId $userId): void;

    /**
     * Remove all assignments for role
     */
    public function removeAllRoleAssignments(RoleId $roleId): void;
} 