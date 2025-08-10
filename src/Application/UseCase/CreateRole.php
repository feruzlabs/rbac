<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Application\UseCase;

use Feruzlabs\Rbac\Application\DTO\CreateRoleRequest;
use Feruzlabs\Rbac\Domain\Entity\Role;
use Feruzlabs\Rbac\Domain\Repository\RoleRepositoryInterface;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;

/**
 * Create Role Use Case
 * 
 * Handles the business logic for creating a new role
 * with proper validation and uniqueness checks.
 */
final class CreateRole
{
    public function __construct(
        private readonly RoleRepositoryInterface $roleRepository,
    ) {
    }

    /**
     * Execute the use case
     * 
     * @return string The ID of the created role
     */
    public function execute(CreateRoleRequest $request): string
    {
        try {
            $organizationId = $request->organizationId 
                ? OrganizationId::fromString($request->organizationId) 
                : null;

            // Check if role already exists in organization
            if ($this->roleRepository->roleExistsInOrganization($request->name, $organizationId)) {
                throw new DomainException(
                    "Role '{$request->name}' already exists in the specified organization"
                );
            }

            // Create the role
            $role = Role::create(
                name: $request->name,
                organizationId: $organizationId,
                description: $request->description,
                isBuiltin: $request->isBuiltin
            );

            // Save the role
            $this->roleRepository->save($role);

            return $role->id->toString();

        } catch (DomainException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new DomainException(
                "Failed to create role: " . $e->getMessage(),
                previous: $e
            );
        }
    }
} 