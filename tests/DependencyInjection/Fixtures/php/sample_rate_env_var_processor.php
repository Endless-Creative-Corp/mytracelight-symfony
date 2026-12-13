<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @var ContainerBuilder $container */
$container->setParameter('env(MYTRACELIGHT_TRACES_SAMPLE_RATE)', '0.5');
$container->setParameter('env(MYTRACELIGHT_PROFILES_SAMPLE_RATE)', '');
$container->setParameter('mytracelight_traces_sample_rate', '%env(mytracelight_sample_rate:MYTRACELIGHT_TRACES_SAMPLE_RATE)%');
$container->setParameter('mytracelight_profiles_sample_rate', '%env(mytracelight_sample_rate:MYTRACELIGHT_PROFILES_SAMPLE_RATE)%');
$container->loadFromExtension('mytracelight', [
    'options' => [],
]);
