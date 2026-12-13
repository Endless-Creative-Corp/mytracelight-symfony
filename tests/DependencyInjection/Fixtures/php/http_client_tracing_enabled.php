<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @var ContainerBuilder $container */
$container->loadFromExtension('mytracelight', [
    'tracing' => [
        'http_client' => [
            'enabled' => true,
        ],
    ],
]);
