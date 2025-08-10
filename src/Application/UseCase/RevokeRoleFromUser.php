<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\UseCase;

use Feruzlabs\Rbac\Domain\Service\RbacService;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;

/**
 * Revoke Role From User Use Case
 * 
 * Handles the business logic for revoking a role from a user
 * with proper validation.
 */
final class RevokeRoleFromUser
{
    public function __construct(
        private readonly RbacService $rbacService,
    ) {
    }

    /**
     * Execute the use case
     */
    public function execute(string $userId, string $roleId): void
    {
        try {
            $userIdVO = UserId::fromString($userId);
            $roleIdVO = RoleId::fromString($roleId);

            // Perform the revocation
            $this->rbacService->revokeRoleFromUser($userIdVO, $roleIdVO);

        } catch (DomainException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new DomainException(
                "Failed to revoke role from user: " . $e->getMessage(),
                previous: $e
            );
        }
    }
} 