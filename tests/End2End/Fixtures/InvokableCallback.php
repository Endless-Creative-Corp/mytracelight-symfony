<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\End2End\Fixtures;

use MyTraceLight\Integration\IntegrationInterface;

final class InvokableCallback
{
    /**
     * @param IntegrationInterface[] $integrations
     *
     * @return IntegrationInterface[]
     */
    public function __invoke(array $integrations): array
    {
        $integrations[] = new TestIntegrationForInvokable();

        return $integrations;
    }
}
