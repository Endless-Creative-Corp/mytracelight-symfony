<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\End2End\Fixtures;

use MyTraceLight\Metrics\Types\Metric;

class MyTraceLightCallbacks
{
    public static function getBeforeSendMetric(): callable
    {
        return static function (Metric $metric): ?Metric {
            if ('test-counter' === $metric->getName()) {
                return null;
            }

            return $metric;
        };
    }
}
