<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle;

use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\AddLoginListenerTagPass;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\BufferFlushPass;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\CacheTracingPass;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\DbalTracingPass;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\HttpClientTracingPass;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\MonologErrorReportingPass;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\MyTraceLightExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class MyTraceLightBundle extends Bundle
{
    public const SDK_IDENTIFIER = 'mytracelight.php.symfony';

    public const SDK_VERSION = '5.17.2';

    /**
     * Overridden because the parent requires the alias to match the
     * underscored class name ("my_trace_light").
     */
    public function getContainerExtension(): ?ExtensionInterface
    {
        if ($this->extension === null) {
            $this->extension = new MyTraceLightExtension();
        }

        return $this->extension ?: null;
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new DbalTracingPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 10);
        $container->addCompilerPass(new CacheTracingPass());
        $container->addCompilerPass(new HttpClientTracingPass());
        $container->addCompilerPass(new AddLoginListenerTagPass());
        $container->addCompilerPass(new BufferFlushPass());
        $container->addCompilerPass(new MonologErrorReportingPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -10);
    }
}
