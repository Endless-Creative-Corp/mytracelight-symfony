<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\EventListener;

use MyTraceLight\Logs\Logs;
use Symfony\Component\HttpKernel\Event\TerminateEvent;

/**
 * RequestListener for mytracelight log related events.
 */
class LogRequestListener
{
    /**
     * Flushes the logs on kernel termination.
     *
     * @param TerminateEvent $event
     *
     * @return void
     */
    public function handleKernelTerminateEvent(TerminateEvent $event): void
    {
        Logs::getInstance()->flush();
    }
}
