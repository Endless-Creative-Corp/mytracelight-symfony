<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @var ContainerBuilder $container */
$container->loadFromExtension('mytracelight', [
    'tracing' => [
        'console' => [
            'excluded_commands' => [
                'foo:bar',
                'bar:foo',
            ],
        ],
    ],
]);
