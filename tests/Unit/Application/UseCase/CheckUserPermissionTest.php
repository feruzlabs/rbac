<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Tests\Unit\Application\UseCase;

use Feruzlabs\Rbac\Application\DTO\CheckUserPermissionRequest;
use Feruzlabs\Rbac\Application\UseCase\CheckUserPermission;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Contracts\PermissionCheckerInterface;
use Feruzlabs\Rbac\Shared\Exceptions\DomainException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit test for CheckUserPermission use case
 */
class CheckUserPermissionTest extends TestCase
{
    private PermissionCheckerInterface|MockObject $permissionChecker;
    private CheckUserPermission $useCase;

    protected function setUp(): void
    {
        $this->permissionChecker = $this->createMock(PermissionCheckerInterface::class);
        $this->useCase = new CheckUserPermission($this->permissionChecker);
    }

    public function testCanCheckPermissionById(): void
    {
        $userId = UserId::generate();
        $permissionId = PermissionId::generate();

        $request = new CheckUserPermissionRequest(
            userId: $userId->toString(),
            permissionId: $permissionId->toString()
        );

        $this->permissionChecker->expects($this->once())
            ->method('userHasPermission')
            ->with($userId, $permissionId)
            ->willReturn(true);

        $response = $this->useCase->execute($request);

        $this->assertTrue($response->hasPermission);
        $this->assertEquals($userId->toString(), $response->userId);
        $this->assertEquals('Permission granted', $response->reason);
    }

    public function testCanCheckPermissionByName(): void
    {
        $userId = UserId::generate();
        $permissionName = 'invoice:read';

        $request = new CheckUserPermissionRequest(
            userId: $userId->toString(),
            permissionName: $permissionName
        );

        $this->permissionChecker->expects($this->once())
            ->method('userHasPermissionByName')
            ->with($userId, $permissionName)
            ->willReturn(true);

        $response = $this->useCase->execute($request);

        $this->assertTrue($response->hasPermission);
        $this->assertEquals($userId->toString(), $response->userId);
    }

    public function testCanCheckResourceActionPermission(): void
    {
        $userId = UserId::generate();
        $resourceId = ResourceId::generate();
        $actionId = ActionId::generate();

        $request = new CheckUserPermissionRequest(
            userId: $userId->toString(),
            resourceId: $resourceId->toString(),
            actionId: $actionId->toString()
        );

        $this->permissionChecker->expects($this->once())
            ->method('userCanPerformAction')
            ->with($userId, $resourceId, $actionId)
            ->willReturn(false);

        $response = $this->useCase->execute($request);

        $this->assertFalse($response->hasPermission);
        $this->assertEquals($userId->toString(), $response->userId);
        $this->assertEquals('Permission denied', $response->reason);
    }

    public function testThrowsExceptionForInvalidRequest(): void
    {
        $request = new CheckUserPermissionRequest(
            userId: UserId::generate()->toString()
        );

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Invalid permission check request: no valid criteria provided');

        $this->useCase->execute($request);
    }

    public function testThrowsExceptionForInvalidUuid(): void
    {
        $request = new CheckUserPermissionRequest(
            userId: 'invalid-uuid',
            permissionId: PermissionId::generate()->toString()
        );

        $this->expectException(\Feruzlabs\Rbac\Shared\Exceptions\InvalidUuidException::class);
        $this->expectExceptionMessage('Invalid UUID format: \'invalid-uuid\'');

        $this->useCase->execute($request);
    }
} 