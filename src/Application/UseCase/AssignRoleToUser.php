<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\UseCase;

use Feruzlabs\Rbac\Application\DTO\AssignRoleToUserRequest;
use Feruzlabs\Rbac\Domain\Service\RbacService;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;
use Feruzlabs\Rbac\Shared\Exceptions\InvalidUuidException;

/**
 * Assign Role to User Use Case
 * 
 * Handles the business logic for assigning a role to a user
 * with proper validation and business rule enforcement.
 */
final class AssignRoleToUser
{
    public function __construct(
        private readonly RbacService $rbacService,
    ) {
    }

    /**
     * Execute the use case
     */
    public function execute(AssignRoleToUserRequest $request): void
    {
        try {
            $userId = UserId::fromString($request->userId);
            $roleId = RoleId::fromString($request->roleId);
            $assignedBy = $request->assignedBy ? UserId::fromString($request->assignedBy) : null;

            // Validate the assignment before processing
            $this->rbacService->validateRoleAssignment($userId, $roleId);

            // Perform the assignment
            $this->rbacService->assignRoleToUser(
                userId: $userId,
                roleId: $roleId,
                assignedBy: $assignedBy,
                expiresAt: $request->expiresAt
            );

        } catch (DomainException $e) {
            throw $e;
        } catch (InvalidUuidException $e) {
            throw new DomainException(
                "Failed to assign role to user: " . $e->getMessage(),
                previous: $e
            );
        } catch (\Exception $e) {
            throw new DomainException(
                "Failed to assign role to user: " . $e->getMessage(),
                previous: $e
            );
        }
    }
} 