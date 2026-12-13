<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\DependencyInjection\Compiler;

use Monolog\Handler\BufferHandler;
use Monolog\Handler\NullHandler;
use PHPUnit\Framework\TestCase;
use MyTraceLight\Monolog\Handler as MyTraceLightHandler;
use MyTraceLight\MyTraceLightBundle\DependencyInjection\Compiler\BufferFlushPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

class BufferFlushPassTest extends TestCase
{
    /**
     * @param Reference[] $services
     *
     * @return string[]
     */
    private function servicesToName(array $services): array
    {
        return array_map(static function ($item) {
            return (string) $item;
        }, $services);
    }

    /**
     * @param Definition $definition
     *
     * @return string[]
     */
    private function argumentToName(Definition $definition): array
    {
        $argument = $definition->getArgument(0);
        $this->assertIsArray($argument);
        $this->assertInstanceOf(Reference::class, $argument[0]);

        return $this->servicesToName($argument);
    }

    /**
     * Tests that the flusher will only container references to handler that wrap mytracelight.
     *
     * @return void
     */
    public function testProcessWithMultipleHandlers(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('mytracelight.handler', new Definition(MyTraceLightHandler::class));
        $container->setDefinition('null.handler', new Definition(NullHandler::class));
        $container->setDefinition('mytracelight.test.handler', new Definition(BufferHandler::class, [new Reference('mytracelight.handler')]));
        $container->setDefinition('other.test.handler', new Definition(BufferHandler::class, [new Reference('null.handler')]));

        (new BufferFlushPass())->process($container);
        $definition = $container->getDefinition('mytracelight.buffer_flusher');
        $serviceIds = $this->argumentToName($definition);
        $this->assertEquals(['mytracelight.test.handler'], $serviceIds);
    }

    /**
     * Tests that if no mytracelight handlers exist, there is also no flusher.
     *
     * @return void
     */
    public function testProcessWithoutMyTraceLightHandler(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('null.handler', new Definition(NullHandler::class));
        $container->setDefinition('other.test.handler', new Definition(BufferHandler::class, [new Reference('null.handler')]));

        (new BufferFlushPass())->process($container);
        $this->assertFalse($container->hasDefinition('mytracelight.buffer_flusher'));
    }

    /**
     * Tests that even if there are multiple mytracelight handler (for some reason), it will only
     * collect them and no others.
     *
     * @return void
     */
    public function testProcessWithMultipleMyTraceLightHandlers(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('mytracelight.handler', new Definition(MyTraceLightHandler::class));
        $container->setDefinition('mytracelight.other.handler', new Definition(MyTraceLightHandler::class));
        $container->setDefinition('null.handler', new Definition(NullHandler::class));
        $container->setDefinition('mytracelight.test.handler', new Definition(BufferHandler::class, [new Reference('mytracelight.handler')]));
        $container->setDefinition('mytracelight.other.test.handler', new Definition(BufferHandler::class, [new Reference('mytracelight.other.handler')]));
        $container->setDefinition('other.test.handler', new Definition(BufferHandler::class, [new Reference('null.handler')]));

        (new BufferFlushPass())->process($container);
        $definition = $container->getDefinition('mytracelight.buffer_flusher');
        $serviceIds = $this->argumentToName($definition);
        $this->assertEquals(['mytracelight.test.handler', 'mytracelight.other.test.handler'], $serviceIds);
    }

    /**
     * Tests that handlers that are named mytracelight will not be flushed because the matching happens by class
     * name and not by service id.
     *
     * @return void
     */
    public function testProcessWithFakeMyTraceLightHandlers(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('mytracelight.handler', new Definition(MyTraceLightHandler::class));
        $container->setDefinition('mytracelight.fake.handler', new Definition(NullHandler::class));
        $container->setDefinition('mytracelight.test.handler', new Definition(BufferHandler::class, [new Reference('mytracelight.handler')]));
        $container->setDefinition('mytracelight.fake.test.handler', new Definition(BufferHandler::class, [new Reference('null.handler')]));

        (new BufferFlushPass())->process($container);
        $definition = $container->getDefinition('mytracelight.buffer_flusher');
        $serviceIds = $this->argumentToName($definition);
        $this->assertEquals(['mytracelight.test.handler'], $serviceIds);
    }

    /**
     * Test that the flusher will work with named arguments.
     *
     * @return void
     */
    public function testProcessWithNamedArguments(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('mytracelight.handler', new Definition(MyTraceLightHandler::class));
        $container->setDefinition('mytracelight.test.handler', new Definition(BufferHandler::class, ['$handler' => new Reference('mytracelight.handler')]));

        (new BufferFlushPass())->process($container);
        $definition = $container->getDefinition('mytracelight.buffer_flusher');
        $serviceIds = $this->argumentToName($definition);
        $this->assertEquals(['mytracelight.test.handler'], $serviceIds);
    }
}
