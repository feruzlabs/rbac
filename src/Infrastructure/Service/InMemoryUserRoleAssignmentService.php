<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Infrastructure\Service;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\Service\UserRoleAssignmentServiceInterface;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Infrastructure\Persistence\InMemory\InMemoryRoleRepository;

/**
 * In-memory implementation of UserRoleAssignmentServiceInterface
 * 
 * Manages user role assignments using the in-memory role repository.
 */
class InMemoryUserRoleAssignmentService implements UserRoleAssignmentServiceInterface
{
    public function __construct(
        private readonly InMemoryRoleRepository $roleRepository,
    ) {
    }

    public function assignRole(
        UserId $userId,
        RoleId $roleId,
        ?UserId $assignedBy = null,
        ?DateTimeInterface $expiresAt = null
    ): void {
        $this->roleRepository->assignRoleToUser($userId, $roleId, $assignedBy, $expiresAt);
    }

    public function revokeRole(UserId $userId, RoleId $roleId): void
    {
        $this->roleRepository->removeRoleFromUser($userId, $roleId);
    }

    public function userHasDirectRole(UserId $userId, RoleId $roleId): bool
    {
        $directRoles = $this->roleRepository->findRolesByUserId($userId);
        
        foreach ($directRoles as $role) {
            if ($role->id->equals($roleId)) {
                return true;
            }
        }
        
        return false;
    }

    public function getDirectUserRoles(UserId $userId): array
    {
        $roles = $this->roleRepository->findRolesByUserId($userId);
        
        return array_map(
            fn($role) => $role->id,
            $roles
        );
    }

    public function roleAssignmentExists(UserId $userId, RoleId $roleId): bool
    {
        return $this->userHasDirectRole($userId, $roleId);
    }

    public function removeAllUserRoles(UserId $userId): void
    {
        $userRoles = $this->getDirectUserRoles($userId);
        
        foreach ($userRoles as $roleId) {
            $this->revokeRole($userId, $roleId);
        }
    }

    public function removeAllRoleAssignments(RoleId $roleId): void
    {
        // This would require iterating through all users to find assignments
        // For simplicity in this in-memory implementation, we'll let the
        // repository handle this during role deletion
    }
} 