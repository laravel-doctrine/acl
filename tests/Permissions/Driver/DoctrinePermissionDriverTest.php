<?php

declare(strict_types=1);

namespace Tests\Permissions;

use Doctrine\DBAL\Driver\Mysqli\Exception\ConnectionFailed;
use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\ORM\EntityRepository;
use LaravelDoctrine\ACL\Permissions\Driver\Doctrine;
use LaravelDoctrine\ACL\Permissions\Permission;
use Mockery as m;
use PHPUnit\Framework\TestCase;

class DoctrinePermissionDriverTest extends TestCase
{
    public function testCanGetAllPermissions(): void
    {
        $repository = m::mock(EntityRepository::class);
        $repository->shouldReceive('findAll')->andReturn([
            new Permission('mocked'),
        ]);

        $driver = new Doctrine($repository);

        $permissions = $driver->getAllPermissions();
        $this->assertTrue($permissions->contains('mocked'));
    }

    public function testShouldNotFailWhenTableDoesNotExist(): void
    {
        $repository = m::mock(EntityRepository::class);
        $repository->shouldReceive('findAll')->once()->andThrow(new TableNotFoundException(
            new ConnectionFailed('Table not found'),
            null,
        ));

        $driver = new Doctrine($repository);

        $this->assertTrue($driver->getAllPermissions()->isEmpty());
    }
}
