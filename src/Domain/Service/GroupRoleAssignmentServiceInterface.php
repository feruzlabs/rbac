<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Service;

use Feruzlabs\Rbac\Domain\ValueObject\GroupId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;

/**
 * Group role assignment service interface
 * 
 * Handles the assignment and management of roles to groups.
 */
interface GroupRoleAssignmentServiceInterface
{
    /**
     * Assign role to group
     */
    public function assignRole(GroupId $groupId, RoleId $roleId): void;

    /**
     * Revoke role from group
     */
    public function revokeRole(GroupId $groupId, RoleId $roleId): void;

    /**
     * Check if group has role assigned
     */
    public function groupHasRole(GroupId $groupId, RoleId $roleId): bool;

    /**
     * Get all roles assigned to group
     * 
     * @return RoleId[]
     */
    public function getGroupRoles(GroupId $groupId): array;

    /**
     * Check if role assignment exists
     */
    public function roleAssignmentExists(GroupId $groupId, RoleId $roleId): bool;

    /**
     * Remove all role assignments for group
     */
    public function removeAllGroupRoles(GroupId $groupId): void;

    /**
     * Remove all group assignments for role
     */
    public function removeAllRoleAssignments(RoleId $roleId): void;
} 