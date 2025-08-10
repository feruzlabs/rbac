<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\UseCase;

use Feruzlabs\Rbac\Application\DTO\CheckUserPermissionRequest;
use Feruzlabs\Rbac\Application\DTO\CheckUserPermissionResponse;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Contracts\PermissionCheckerInterface;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;
use Feruzlabs\Rbac\Shared\Exceptions\InvalidUuidException;

/**
 * Check User Permission Use Case
 * 
 * Handles the business logic for checking if a user has
 * specific permissions in the RBAC system.
 */
final class CheckUserPermission
{
    public function __construct(
        private readonly PermissionCheckerInterface $permissionChecker,
    ) {
    }

    /**
     * Execute the use case
     */
    public function execute(CheckUserPermissionRequest $request): CheckUserPermissionResponse
    {
        try {
            $userId = UserId::fromString($request->userId);

            $hasPermission = match (true) {
                $request->isPermissionIdCheck() => $this->checkByPermissionId($userId, $request->permissionId),
                $request->isPermissionNameCheck() => $this->checkByPermissionName($userId, $request->permissionName),
                $request->isResourceActionCheck() => $this->checkByResourceAction($userId, $request->resourceId, $request->actionId),
                default => throw new DomainException('Invalid permission check request: no valid criteria provided')
            };

            return $hasPermission
                ? CheckUserPermissionResponse::allowed($request->userId)
                : CheckUserPermissionResponse::denied($request->userId);

        } catch (DomainException $e) {
            throw $e;
        } catch (InvalidUuidException $e) {
            throw new DomainException(
                "Failed to check user permission: " . $e->getMessage(),
                previous: $e
            );
        } catch (\Exception $e) {
            throw new DomainException(
                "Failed to check user permission: " . $e->getMessage(),
                previous: $e
            );
        }
    }

    /**
     * Check permission by permission ID
     */
    private function checkByPermissionId(UserId $userId, string $permissionId): bool
    {
        $permission = PermissionId::fromString($permissionId);
        return $this->permissionChecker->userHasPermission($userId, $permission);
    }

    /**
     * Check permission by permission name
     */
    private function checkByPermissionName(UserId $userId, string $permissionName): bool
    {
        return $this->permissionChecker->userHasPermissionByName($userId, $permissionName);
    }

    /**
     * Check permission by resource and action
     */
    private function checkByResourceAction(UserId $userId, string $resourceId, string $actionId): bool
    {
        $resource = ResourceId::fromString($resourceId);
        $action = ActionId::fromString($actionId);
        return $this->permissionChecker->userCanPerformAction($userId, $resource, $action);
    }
} 