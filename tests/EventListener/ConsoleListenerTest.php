<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\EventListener;

use MyTraceLight\MyTraceLightBundle\EventListener\ConsoleListener;

final class ConsoleListenerTest extends AbstractConsoleListenerTest
{
    /**
     * {@inheritdoc}
     */
    protected static function getListenerClass(): string
    {
        return ConsoleListener::class;
    }
}
