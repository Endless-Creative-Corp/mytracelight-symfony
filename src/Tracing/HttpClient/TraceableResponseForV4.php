<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tracing\HttpClient;

/**
 * @internal
 */
final class TraceableResponseForV4 extends AbstractTraceableResponse
{
    /**
     * {@inheritdoc}
     */
    public function getInfo(string $type = null)
    {
        return $this->response->getInfo($type);
    }
}
