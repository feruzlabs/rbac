<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Tests\Unit\Domain\ValueObject;

use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use Feruzlabs\Rbac\Shared\Exceptions\InvalidUuidException;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

/**
 * Unit test for AbstractUuid value object
 */
class AbstractUuidTest extends TestCase
{
    public function testCanCreateFromValidUuid(): void
    {
        $validUuid = Uuid::uuid7()->toString();
        $userId = UserId::fromString($validUuid);
        
        $this->assertEquals($validUuid, $userId->toString());
    }

    public function testGeneratesValidUuidV7(): void
    {
        $userId = UserId::generate();
        $uuid = $userId->getUuid();
        
        $this->assertInstanceOf(UuidInterface::class, $uuid);
        $this->assertEquals(7, $uuid->getVersion());
        $this->assertTrue(Uuid::isValid($uuid->toString()));
    }

    public function testThrowsExceptionForInvalidUuid(): void
    {
        $this->expectException(InvalidUuidException::class);
        $this->expectExceptionMessage("Invalid UUID format: 'invalid-uuid'");
        
        UserId::fromString('invalid-uuid');
    }

    public function testEqualsReturnsTrueForSameUuid(): void
    {
        $uuid = Uuid::uuid7()->toString();
        $userId1 = UserId::fromString($uuid);
        $userId2 = UserId::fromString($uuid);
        
        $this->assertTrue($userId1->equals($userId2));
    }

    public function testEqualsReturnsFalseForDifferentUuid(): void
    {
        $userId1 = UserId::fromString(Uuid::uuid7()->toString());
        $userId2 = UserId::fromString(Uuid::uuid7()->toString());
        
        $this->assertFalse($userId1->equals($userId2));
    }

    public function testToStringReturnsUuidValue(): void
    {
        $uuid = Uuid::uuid7()->toString();
        $userId = UserId::fromString($uuid);
        
        $this->assertEquals($uuid, (string) $userId);
    }

    public function testGeneratedUuidsAreUnique(): void
    {
        $uuid1 = UserId::generate();
        $uuid2 = UserId::generate();
        
        $this->assertNotEquals($uuid1->toString(), $uuid2->toString());
    }

    public function testGeneratedUuidsAreTimeOrdered(): void
    {
        $uuid1 = UserId::generate();
        usleep(1000); // 1ms delay
        $uuid2 = UserId::generate();
        
        // UUIDv7 should be time-ordered (uuid1 should be earlier than or equal to uuid2)
        $this->assertLessThanOrEqual(
            $uuid2->getUuid()->getDateTime()->getTimestamp(),
            $uuid1->getUuid()->getDateTime()->getTimestamp()
        );
    }
} 