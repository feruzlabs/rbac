<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Infrastructure\Service;

use Feruzlabs\Rbac\Domain\Service\GroupRoleAssignmentServiceInterface;
use Feruzlabs\Rbac\Domain\ValueObject\GroupId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Infrastructure\Persistence\InMemory\InMemoryRoleRepository;

/**
 * In-memory implementation of GroupRoleAssignmentServiceInterface
 * 
 * Manages group role assignments using the in-memory role repository.
 */
class InMemoryGroupRoleAssignmentService implements GroupRoleAssignmentServiceInterface
{
    public function __construct(
        private readonly InMemoryRoleRepository $roleRepository,
    ) {
    }

    public function assignRole(GroupId $groupId, RoleId $roleId): void
    {
        $this->roleRepository->assignRoleToGroup($groupId->toString(), $roleId);
    }

    public function revokeRole(GroupId $groupId, RoleId $roleId): void
    {
        // Implementation would remove the role from group
        // For now, this is a placeholder - would need additional methods in repository
    }

    public function groupHasRole(GroupId $groupId, RoleId $roleId): bool
    {
        // Implementation would check if group has role
        // For now, this is a placeholder - would need additional methods in repository
        return false;
    }

    public function getGroupRoles(GroupId $groupId): array
    {
        // Implementation would return all roles for group
        // For now, this is a placeholder - would need additional methods in repository
        return [];
    }

    public function roleAssignmentExists(GroupId $groupId, RoleId $roleId): bool
    {
        return $this->groupHasRole($groupId, $roleId);
    }

    public function removeAllGroupRoles(GroupId $groupId): void
    {
        $groupRoles = $this->getGroupRoles($groupId);
        
        foreach ($groupRoles as $roleId) {
            $this->revokeRole($groupId, $roleId);
        }
    }

    public function removeAllRoleAssignments(RoleId $roleId): void
    {
        // This would require iterating through all groups to find assignments
        // For simplicity in this in-memory implementation, we'll let the
        // repository handle this during role deletion
    }
} 