<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\End2End;

use PHPUnit\Framework\TestCase;
use MyTraceLight\Client;
use MyTraceLight\MyTraceLightBundle\Tests\End2End\App\KernelWithExtraConfig;
use MyTraceLight\MyTraceLightBundle\Tests\End2End\Fixtures\TestIntegrationForFactory;
use MyTraceLight\MyTraceLightBundle\Tests\End2End\Fixtures\TestIntegrationForInvokable;
use MyTraceLight\State\HubInterface;

/**
 * @runTestsInSeparateProcesses
 */
final class IntegrationsCallbacksEnd2EndTest extends TestCase
{
    public function testInvokableServiceCallback(): void
    {
        $kernel = new KernelWithExtraConfig([
            __DIR__ . '/App/config.yml',
            __DIR__ . '/Fixtures/config_invokable.yaml',
        ]);
        $kernel->boot();

        /**
         * @var HubInterface $hub
         */
        $hub = $kernel->getContainer()->get('test.hub');
        /**
         * @var Client $client
         */
        $client = $hub->getClient();

        // This integration is added by the declared service
        $this->assertNotNull($client->getIntegration(TestIntegrationForInvokable::class));

        $kernel->shutdown();
    }

    public function testFactoryServiceCallback(): void
    {
        $kernel = new KernelWithExtraConfig([
            __DIR__ . '/App/config.yml',
            __DIR__ . '/Fixtures/config_factory.yaml',
        ]);
        $kernel->boot();

        /**
         * @var HubInterface $hub
         */
        $hub = $kernel->getContainer()->get('test.hub');
        /**
         * @var Client $client
         */
        $client = $hub->getClient();

        // This integration is added by the declared service
        $this->assertNotNull($client->getIntegration(TestIntegrationForFactory::class));

        $kernel->shutdown();
    }
}
