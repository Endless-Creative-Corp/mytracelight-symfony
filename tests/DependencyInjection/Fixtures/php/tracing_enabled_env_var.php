<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @var ContainerBuilder $container */
$container->setParameter('env(MYTRACELIGHT_TRACING)', 'false');
$container->loadFromExtension('mytracelight', [
    'tracing' => [
        'enabled' => '%env(bool:MYTRACELIGHT_TRACING)%',
    ],
]);
