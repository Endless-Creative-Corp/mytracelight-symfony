<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler;

use Monolog\Handler\BufferHandler;
use MyTraceLight\Monolog\Handler as MyTraceLightHandler;
use MyTraceLight\MyTraceLightBundle\EventListener\BufferFlusher;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

class BufferFlushPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $mytracelightBufferHandlers = $this->findMyTraceLightBufferHandlers($container);

        if (empty($mytracelightBufferHandlers)) {
            return;
        }

        $flusherDefinition = new Definition(BufferFlusher::class);
        $flusherDefinition->setArguments([$mytracelightBufferHandlers]);
        $flusherDefinition->addTag('kernel.event_subscriber');

        $container->setDefinition('mytracelight.buffer_flusher', $flusherDefinition);
    }

    /**
     * Finds all {@link BufferHandler} that wrap {@link MyTraceLightHandler} and register a service
     * that will flush them on KernelEvents::TERMINATE to make sure that all events retain
     * breadcrumbs and context information.
     *
     * @return Reference[]
     */
    private function findMyTraceLightBufferHandlers(ContainerBuilder $container): array
    {
        $mytracelightBufferHandlers = [];

        foreach ($container->getDefinitions() as $serviceId => $definition) {
            if (BufferHandler::class === $definition->getClass()) {
                $arguments = $definition->getArguments();
                if (!empty($arguments)) {
                    // The first argument of BufferHandler is the HandlerInterface, which
                    // can be a MyTraceLightHandler. Missing argument will be ignored.
                    $firstArgument = $arguments[0] ?? $arguments['$handler'] ?? null;

                    if ($firstArgument instanceof Reference) {
                        $referencedServiceId = (string) $firstArgument;
                        try {
                            $referencedDefinition = $container->findDefinition($referencedServiceId);

                            if (MyTraceLightHandler::class === $referencedDefinition->getClass()) {
                                $mytracelightBufferHandlers[] = new Reference($serviceId);
                            }
                        } catch (\Exception $e) {
                            // If the service from the first argument doesn't exist we just keep going
                            continue;
                        }
                    }
                }
            }
        }

        return $mytracelightBufferHandlers;
    }
}
