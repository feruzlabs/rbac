<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Infrastructure\Persistence\InMemory;

use Feruzlabs\Rbac\Domain\Entity\Role;
use Feruzlabs\Rbac\Domain\Repository\RoleRepositoryInterface;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * In-memory implementation of RoleRepositoryInterface
 * 
 * Provides a simple in-memory storage for Role entities.
 * Includes support for role hierarchy and user assignments.
 */
class InMemoryRoleRepository implements RoleRepositoryInterface
{
    /**
     * @var array<string, Role>
     */
    private array $roles = [];

    /**
     * @var array<string, array<string, true>> Role hierarchy: parent -> children
     */
    private array $roleHierarchy = [];

    /**
     * @var array<string, array<string, array{assigned_by: ?string, assigned_at: \DateTimeInterface, expires_at: ?\DateTimeInterface}>>
     */
    private array $userRoles = [];

    /**
     * @var array<string, array<string, true>> Group roles: group_id -> role_ids
     */
    private array $groupRoles = [];

    /**
     * @var array<string, array<string, true>> User groups: user_id -> group_ids
     */
    private array $userGroups = [];

    public function save(Role $role): void
    {
        $this->roles[$role->id->toString()] = $role;
    }

    public function findById(RoleId $id): ?Role
    {
        return $this->roles[$id->toString()] ?? null;
    }

    public function findByName(string $name, ?OrganizationId $organizationId = null): ?Role
    {
        foreach ($this->roles as $role) {
            if ($role->name === $name && $role->belongsToOrganization($organizationId)) {
                return $role;
            }
        }
        return null;
    }

    public function findByOrganization(?OrganizationId $organizationId = null): array
    {
        return array_filter(
            $this->roles,
            fn(Role $role) => $role->belongsToOrganization($organizationId)
        );
    }

    public function findBuiltinRoles(): array
    {
        return array_filter(
            $this->roles,
            fn(Role $role) => $role->isBuiltin()
        );
    }

    public function findRolesByUserId(UserId $userId): array
    {
        $userIdStr = $userId->toString();
        $roleIds = array_keys($this->userRoles[$userIdStr] ?? []);
        
        $roles = [];
        foreach ($roleIds as $roleId) {
            $role = $this->findById(RoleId::fromString($roleId));
            if ($role !== null) {
                $roles[] = $role;
            }
        }
        
        return $roles;
    }

    public function findEffectiveRolesByUserId(UserId $userId): array
    {
        $roles = [];
        $userIdStr = $userId->toString();
        
        // Direct user roles
        $directRoles = $this->findRolesByUserId($userId);
        foreach ($directRoles as $role) {
            $roles[$role->id->toString()] = $role;
        }
        
        // Roles through groups
        $userGroupIds = array_keys($this->userGroups[$userIdStr] ?? []);
        foreach ($userGroupIds as $groupId) {
            $groupRoleIds = array_keys($this->groupRoles[$groupId] ?? []);
            foreach ($groupRoleIds as $roleId) {
                $role = $this->findById(RoleId::fromString($roleId));
                if ($role !== null) {
                    $roles[$role->id->toString()] = $role;
                }
            }
        }
        
        return array_values($roles);
    }

    public function findParentRoles(RoleId $roleId): array
    {
        $roleIdStr = $roleId->toString();
        $parentRoles = [];
        
        foreach ($this->roleHierarchy as $parentId => $children) {
            if (isset($children[$roleIdStr])) {
                $role = $this->findById(RoleId::fromString($parentId));
                if ($role !== null) {
                    $parentRoles[] = $role;
                }
            }
        }
        
        return $parentRoles;
    }

    public function findChildRoles(RoleId $roleId): array
    {
        $roleIdStr = $roleId->toString();
        $childRoleIds = array_keys($this->roleHierarchy[$roleIdStr] ?? []);
        
        $childRoles = [];
        foreach ($childRoleIds as $childRoleId) {
            $role = $this->findById(RoleId::fromString($childRoleId));
            if ($role !== null) {
                $childRoles[] = $role;
            }
        }
        
        return $childRoles;
    }

    public function roleExistsInOrganization(string $name, ?OrganizationId $organizationId = null): bool
    {
        return $this->findByName($name, $organizationId) !== null;
    }

    public function deleteById(RoleId $id): void
    {
        $roleIdStr = $id->toString();
        unset($this->roles[$roleIdStr]);
        unset($this->roleHierarchy[$roleIdStr]);
        
        // Remove from hierarchy where this role is a child
        foreach ($this->roleHierarchy as $parentId => $children) {
            unset($this->roleHierarchy[$parentId][$roleIdStr]);
        }
        
        // Remove role assignments
        foreach ($this->userRoles as $userId => $roles) {
            unset($this->userRoles[$userId][$roleIdStr]);
        }
        
        foreach ($this->groupRoles as $groupId => $roles) {
            unset($this->groupRoles[$groupId][$roleIdStr]);
        }
    }

    public function countByOrganization(?OrganizationId $organizationId = null): int
    {
        return count($this->findByOrganization($organizationId));
    }

    // Helper methods for testing and managing relationships

    public function assignRoleToUser(UserId $userId, RoleId $roleId, ?UserId $assignedBy = null, ?\DateTimeInterface $expiresAt = null): void
    {
        $userIdStr = $userId->toString();
        $roleIdStr = $roleId->toString();
        
        $this->userRoles[$userIdStr][$roleIdStr] = [
            'assigned_by' => $assignedBy?->toString(),
            'assigned_at' => new \DateTimeImmutable(),
            'expires_at' => $expiresAt,
        ];
    }

    public function removeRoleFromUser(UserId $userId, RoleId $roleId): void
    {
        $userIdStr = $userId->toString();
        $roleIdStr = $roleId->toString();
        unset($this->userRoles[$userIdStr][$roleIdStr]);
    }

    public function assignRoleToGroup(string $groupId, RoleId $roleId): void
    {
        $this->groupRoles[$groupId][$roleId->toString()] = true;
    }

    public function addUserToGroup(UserId $userId, string $groupId): void
    {
        $this->userGroups[$userId->toString()][$groupId] = true;
    }

    public function clear(): void
    {
        $this->roles = [];
        $this->roleHierarchy = [];
        $this->userRoles = [];
        $this->groupRoles = [];
        $this->userGroups = [];
    }
} 