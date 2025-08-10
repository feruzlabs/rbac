<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\Role;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * Repository interface for Role entity
 * 
 * Defines the contract for role data persistence operations
 * including role hierarchy and assignment queries.
 */
interface RoleRepositoryInterface
{
    /**
     * Save a role entity
     */
    public function save(Role $role): void;

    /**
     * Find role by ID
     */
    public function findById(RoleId $id): ?Role;

    /**
     * Find role by name within organization
     */
    public function findByName(string $name, ?OrganizationId $organizationId = null): ?Role;

    /**
     * Find all roles for organization
     * 
     * @return Role[]
     */
    public function findByOrganization(?OrganizationId $organizationId = null): array;

    /**
     * Find built-in/system roles
     * 
     * @return Role[]
     */
    public function findBuiltinRoles(): array;

    /**
     * Find roles assigned to user
     * 
     * @return Role[]
     */
    public function findRolesByUserId(UserId $userId): array;

    /**
     * Find roles assigned to user including through groups
     * 
     * @return Role[]
     */
    public function findEffectiveRolesByUserId(UserId $userId): array;

    /**
     * Find parent roles in hierarchy
     * 
     * @return Role[]
     */
    public function findParentRoles(RoleId $roleId): array;

    /**
     * Find child roles in hierarchy
     * 
     * @return Role[]
     */
    public function findChildRoles(RoleId $roleId): array;

    /**
     * Check if role exists in organization
     */
    public function roleExistsInOrganization(string $name, ?OrganizationId $organizationId = null): bool;

    /**
     * Delete role by ID
     */
    public function deleteById(RoleId $id): void;

    /**
     * Get roles count for organization
     */
    public function countByOrganization(?OrganizationId $organizationId = null): int;
} 