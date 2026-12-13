<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\End2End;

use PHPUnit\Framework\TestCase;
use MyTraceLight\MyTraceLightBundle\Tests\End2End\App\KernelWithExtraConfig;
use MyTraceLight\State\HubInterface;

use function MyTraceLight\getOtlpTracesEndpointUrl;

/**
 * @runTestsInSeparateProcesses
 */
final class OtlpTracesEndpointEnd2EndTest extends TestCase
{
    public function testOTLPIntegration(): void
    {
        $kernel = new KernelWithExtraConfig([
            __DIR__ . '/Fixtures/config_otlp_default.yaml',
        ]);
        $kernel->boot();

        /** @var HubInterface $hub */
        $hub = $kernel->getContainer()->get('test.hub');
        $this->assertNotNull($hub->getClient());
        $this->assertNotNull($hub->getIntegration(\MyTraceLight\Integration\OTLPIntegration::class));

        $this->assertSame(
            'http://example.com/mytracelight/api/1/integration/otlp/v1/traces/',
            getOtlpTracesEndpointUrl()
        );

        $kernel->shutdown();
    }
}
