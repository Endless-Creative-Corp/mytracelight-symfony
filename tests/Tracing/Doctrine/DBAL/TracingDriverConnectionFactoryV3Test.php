<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\Tracing\Doctrine\DBAL;

use Doctrine\DBAL\Driver\Connection;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Platforms\DB2Platform;
use Doctrine\DBAL\Platforms\OraclePlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Platforms\SqlitePlatform;
use Doctrine\DBAL\Platforms\SQLServerPlatform;
use PHPUnit\Framework\MockObject\MockObject;
use MyTraceLight\MyTraceLightBundle\Tests\DoctrineTestCase;
use MyTraceLight\MyTraceLightBundle\Tests\Tracing\Doctrine\DBAL\Fixture\ServerInfoAwareConnectionStub;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnection;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionFactory;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionForV2V3;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingServerInfoAwareDriverConnection;
use MyTraceLight\State\HubInterface;

final class TracingDriverConnectionFactoryV3Test extends DoctrineTestCase
{
    /**
     * @var MockObject&HubInterface
     */
    private $hub;

    /**
     * @var MockObject&AbstractPlatform
     */
    private $databasePlatform;

    /**
     * @var TracingDriverConnectionFactory
     */
    private $tracingDriverConnectionFactory;

    public static function setUpBeforeClass(): void
    {
        if (!self::isDoctrineDBALVersion3Installed()) {
            self::markTestSkipped('This test requires the "doctrine/dbal: ^3.3" Composer package.');
        }
    }

    protected function setUp(): void
    {
        $this->hub = $this->createMock(HubInterface::class);
        $this->databasePlatform = $this->createMock(AbstractPlatform::class);
        $this->tracingDriverConnectionFactory = new TracingDriverConnectionFactory($this->hub);
    }

    /**
     * @dataProvider createDataProvider
     *
     * @param class-string<AbstractPlatform> $databasePlatformFqcn
     */
    public function testCreate(string $databasePlatformFqcn, string $expectedDatabasePlatform): void
    {
        $connection = $this->createMock(Connection::class);
        $databasePlatform = $this->createMock($databasePlatformFqcn);
        $driverConnection = $this->tracingDriverConnectionFactory->create($connection, $databasePlatform, []);
        $expectedDriverConnection = new TracingDriverConnectionForV2V3($this->hub, $connection, $expectedDatabasePlatform, []);

        $this->assertEquals($expectedDriverConnection, $driverConnection);
    }

    public function testCreateCanIgnorePrepareSpans(): void
    {
        $connection = $this->createMock(Connection::class);
        $databasePlatform = $this->createMock(AbstractPlatform::class);
        $tracingDriverConnectionFactory = new TracingDriverConnectionFactory($this->hub, true);
        $driverConnection = $tracingDriverConnectionFactory->create($connection, $databasePlatform, []);
        $expectedDriverConnection = new TracingDriverConnectionForV2V3($this->hub, $connection, 'other_sql', [], true);

        $this->assertEquals($expectedDriverConnection, $driverConnection);
    }

    public static function createDataProvider(): \Generator
    {
        yield [
            AbstractMySQLPlatform::class,
            'mysql',
        ];

        yield [
            DB2Platform::class,
            'db2',
        ];

        yield [
            OraclePlatform::class,
            'oracle',
        ];

        yield [
            PostgreSQLPlatform::class,
            'postgresql',
        ];

        yield [
            SqlitePlatform::class,
            'sqlite',
        ];

        yield [
            SQLServerPlatform::class,
            'mssql',
        ];

        yield [
            AbstractPlatform::class,
            'other_sql',
        ];
    }

    public function testCreateWithServerInfoAwareConnection(): void
    {
        $connection = $this->createMock(ServerInfoAwareConnectionStub::class);
        $driverConnection = $this->tracingDriverConnectionFactory->create($connection, $this->databasePlatform, []);
        $expectedDriverConnection = new TracingServerInfoAwareDriverConnection(new TracingDriverConnection($this->hub, $connection, 'other_sql', []));

        $this->assertEquals($expectedDriverConnection, $driverConnection);
    }

    public function testCreateWithServerInfoAwareConnectionCanIgnorePrepareSpans(): void
    {
        $connection = $this->createMock(ServerInfoAwareConnectionStub::class);
        $tracingDriverConnectionFactory = new TracingDriverConnectionFactory($this->hub, true);
        $driverConnection = $tracingDriverConnectionFactory->create($connection, $this->databasePlatform, []);
        $expectedDriverConnection = new TracingServerInfoAwareDriverConnection(new TracingDriverConnection($this->hub, $connection, 'other_sql', [], true));

        $this->assertEquals($expectedDriverConnection, $driverConnection);
    }
}
