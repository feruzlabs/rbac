<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Tests\Unit\Application\UseCase;

use DateTimeImmutable;
use Feruzlabs\Rbac\Application\DTO\AssignRoleToUserRequest;
use Feruzlabs\Rbac\Application\UseCase\AssignRoleToUser;
use Feruzlabs\Rbac\Domain\Service\RbacService;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit test for AssignRoleToUser use case
 */
class AssignRoleToUserTest extends TestCase
{
    private RbacService|MockObject $rbacService;
    private AssignRoleToUser $useCase;

    protected function setUp(): void
    {
        $this->rbacService = $this->createMock(RbacService::class);
        $this->useCase = new AssignRoleToUser($this->rbacService);
    }

    public function testCanAssignRoleToUser(): void
    {
        $userId = UserId::generate();
        $roleId = RoleId::generate();
        $assignedBy = UserId::generate();
        $expiresAt = new DateTimeImmutable('+30 days');

        $request = new AssignRoleToUserRequest(
            userId: $userId->toString(),
            roleId: $roleId->toString(),
            assignedBy: $assignedBy->toString(),
            expiresAt: $expiresAt
        );

        $this->rbacService->expects($this->once())
            ->method('validateRoleAssignment')
            ->with($userId, $roleId);

        $this->rbacService->expects($this->once())
            ->method('assignRoleToUser')
            ->with($userId, $roleId, $assignedBy, $expiresAt);

        $this->useCase->execute($request);
    }

    public function testThrowsExceptionWhenValidationFails(): void
    {
        $userId = UserId::generate();
        $roleId = RoleId::generate();

        $request = new AssignRoleToUserRequest(
            userId: $userId->toString(),
            roleId: $roleId->toString()
        );

        $this->rbacService->expects($this->once())
            ->method('validateRoleAssignment')
            ->with($userId, $roleId)
            ->willThrowException(new DomainException('Validation failed'));

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Validation failed');

        $this->useCase->execute($request);
    }

    public function testThrowsExceptionWhenAssignmentFails(): void
    {
        $userId = UserId::generate();
        $roleId = RoleId::generate();

        $request = new AssignRoleToUserRequest(
            userId: $userId->toString(),
            roleId: $roleId->toString()
        );

        $this->rbacService->expects($this->once())
            ->method('validateRoleAssignment')
            ->with($userId, $roleId);

        $this->rbacService->expects($this->once())
            ->method('assignRoleToUser')
            ->with($userId, $roleId, null, null)
            ->willThrowException(new DomainException('Assignment failed'));

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Assignment failed');

        $this->useCase->execute($request);
    }

    public function testThrowsExceptionForInvalidUuid(): void
    {
        $request = new AssignRoleToUserRequest(
            userId: 'invalid-uuid',
            roleId: RoleId::generate()->toString()
        );

        $this->expectException(\Feruzlabs\Rbac\Shared\Exceptions\InvalidUuidException::class);
        $this->expectExceptionMessage('Invalid UUID format: \'invalid-uuid\'');

        $this->useCase->execute($request);
    }
} 