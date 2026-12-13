<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\EventListener;

use MyTraceLight\Metrics\TraceMetrics;
use Symfony\Component\HttpKernel\Event\TerminateEvent;

/**
 * RequestListener for mytracelight metrics.
 */
class MetricsRequestListener
{
    /**
     * Flushes all metrics on kernel termination.
     *
     * @param TerminateEvent $event
     *
     * @return void
     */
    public function handleKernelTerminateEvent(TerminateEvent $event): void
    {
        TraceMetrics::getInstance()->flush();
    }
}
