<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\Tracing\Doctrine\DBAL\Fixture;

use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionInterface;

interface NativeDriverConnectionInterfaceStub extends TracingDriverConnectionInterface
{
    /**
     * @return object|resource
     */
    public function getNativeConnection();
}
