<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\End2End\Fixtures;

final class FactoryCallback
{
    public static function factory(): callable
    {
        return static function (array $integrations): array {
            $integrations[] = new TestIntegrationForFactory();

            return $integrations;
        };
    }
}
