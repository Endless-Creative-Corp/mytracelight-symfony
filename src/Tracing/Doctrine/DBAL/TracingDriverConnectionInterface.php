<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL;

use Doctrine\DBAL\Driver\Connection;

/**
 * @method resource|object getNativeConnection()
 */
interface TracingDriverConnectionInterface extends Connection
{
    public function getWrappedConnection(): Connection;
}
