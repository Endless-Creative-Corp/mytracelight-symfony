<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @var ContainerBuilder $container */
$container->loadFromExtension('mytracelight', [
    'options' => [
        'class_serializers' => [
            'Symfony\\Component\\Console\\Input\\InputInterface' => 'MyTraceLight\\MyTraceLightBundle\\Serializer\\ConsoleInputSerializer',
        ],
    ],
]);
