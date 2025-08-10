<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Tests\Unit\Domain\Entity;

use DateTimeImmutable;
use Feruzlabs\Rbac\Domain\Entity\Permission;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;
use PHPUnit\Framework\TestCase;

/**
 * Unit test for Permission entity
 */
class PermissionTest extends TestCase
{
    public function testCanCreatePermission(): void
    {
        $id = PermissionId::generate();
        $resourceId = ResourceId::generate();
        $actionId = ActionId::generate();
        $createdAt = new DateTimeImmutable();
        
        $permission = new Permission(
            id: $id,
            resourceId: $resourceId,
            actionId: $actionId,
            name: 'invoice:read',
            description: 'Permission to read invoices',
            createdAt: $createdAt
        );
        
        $this->assertEquals($id, $permission->id);
        $this->assertEquals($resourceId, $permission->resourceId);
        $this->assertEquals($actionId, $permission->actionId);
        $this->assertEquals('invoice:read', $permission->name);
        $this->assertEquals('Permission to read invoices', $permission->description);
        $this->assertEquals($createdAt, $permission->createdAt);
    }

    public function testCanCreatePermissionWithStaticFactory(): void
    {
        $resourceId = ResourceId::generate();
        $actionId = ActionId::generate();
        
        $permission = Permission::create(
            resourceId: $resourceId,
            actionId: $actionId,
            name: 'invoice:write',
            description: 'Permission to write invoices'
        );
        
        $this->assertInstanceOf(PermissionId::class, $permission->id);
        $this->assertEquals($resourceId, $permission->resourceId);
        $this->assertEquals($actionId, $permission->actionId);
        $this->assertEquals('invoice:write', $permission->name);
        $this->assertEquals('Permission to write invoices', $permission->description);
        $this->assertInstanceOf(DateTimeImmutable::class, $permission->createdAt);
    }

    public function testCanUpdatePermissionInfo(): void
    {
        $resourceId = ResourceId::generate();
        $actionId = ActionId::generate();
        
        $permission = Permission::create(
            resourceId: $resourceId,
            actionId: $actionId,
            name: 'invoice:read',
            description: 'Permission to read invoices'
        );
        
        $updatedPermission = $permission->withUpdatedInfo(
            name: 'invoice:read_all',
            description: 'Permission to read all invoices'
        );
        
        // Original permission should remain unchanged
        $this->assertEquals('invoice:read', $permission->name);
        $this->assertEquals('Permission to read invoices', $permission->description);
        
        // Updated permission should have new values
        $this->assertEquals($permission->id, $updatedPermission->id);
        $this->assertEquals($permission->resourceId, $updatedPermission->resourceId);
        $this->assertEquals($permission->actionId, $updatedPermission->actionId);
        $this->assertEquals('invoice:read_all', $updatedPermission->name);
        $this->assertEquals('Permission to read all invoices', $updatedPermission->description);
    }

    public function testGetIdentifierReturnsName(): void
    {
        $permission = Permission::create(
            resourceId: ResourceId::generate(),
            actionId: ActionId::generate(),
            name: 'invoice:read'
        );
        
        $this->assertEquals('invoice:read', $permission->getIdentifier());
    }
} 