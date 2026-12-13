<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class PhpMyTraceLightExtensionTest extends MyTraceLightExtensionTest
{
    protected function loadFixture(ContainerBuilder $container, string $fixtureFile): void
    {
        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/Fixtures/php'));
        $loader->load($fixtureFile . '.php');
    }
}
