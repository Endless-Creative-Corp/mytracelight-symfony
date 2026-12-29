<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use MyTraceLight\ClientInterface;
use MyTraceLight\Options;
use MyTraceLight\MyTraceLightBundle\Twig\MyTraceLightExtension;
use MyTraceLight\MyTraceLightSdk;
use MyTraceLight\State\Hub;
use MyTraceLight\State\Scope;
use MyTraceLight\Tracing\PropagationContext;
use MyTraceLight\Tracing\SpanId;
use MyTraceLight\Tracing\TraceId;
use MyTraceLight\Tracing\Transaction;
use MyTraceLight\Tracing\TransactionContext;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

use function MyTraceLight\continueTrace;

final class MyTraceLightExtensionTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        if (!self::isTwigBundlePackageInstalled()) {
            self::markTestSkipped('This test requires the "symfony/twig-bundle" Composer package to be installed.');
        }
    }

    public function testTraceMetaFunctionWithNoActiveSpan(): void
    {
        $environment = new Environment(new ArrayLoader(['foo.twig' => '{{ mytracelight_trace_meta() }}']));
        $environment->addExtension(new MyTraceLightExtension());

        $propagationContext = PropagationContext::fromDefaults();
        $propagationContext->setTraceId(new TraceId('566e3688a61d4bc888951642d6f14a19'));
        $propagationContext->setSpanId(new SpanId('566e3688a61d4bc8'));

        $hub = new Hub(null, new Scope($propagationContext));

        MyTraceLightSdk::setCurrentHub($hub);

        $this->assertSame('<meta name="mytracelight-trace" content="566e3688a61d4bc888951642d6f14a19-566e3688a61d4bc8" />', $environment->render('foo.twig'));
    }

    public function testTraceMetaFunctionWithActiveSpan(): void
    {
        $environment = new Environment(new ArrayLoader(['foo.twig' => '{{ mytracelight_trace_meta() }}']));
        $environment->addExtension(new MyTraceLightExtension());

        $client = $this->createMock(ClientInterface::class);
        $client->expects($this->atLeastOnce())
            ->method('getOptions')
            ->willReturn(new Options([
                'traces_sample_rate' => 1.0,
                'release' => '1.0.0',
                'environment' => 'development',
            ]));

        $hub = new Hub($client);

        MyTraceLightSdk::setCurrentHub($hub);

        $transaction = new Transaction(new TransactionContext());
        $transaction->setTraceId(new TraceId('a3c01c41d7b94b90aee23edac90f4319'));
        $transaction->setSpanId(new SpanId('e69c2aef0ec34f2a'));
        $transaction->setSampled(true);

        $hub->setSpan($transaction);

        $this->assertSame('<meta name="mytracelight-trace" content="a3c01c41d7b94b90aee23edac90f4319-e69c2aef0ec34f2a-1" />', $environment->render('foo.twig'));
    }

    public function testBaggageMetaFunctionWithNoActiveSpan(): void
    {
        $environment = new Environment(new ArrayLoader(['foo.twig' => '{{ mytracelight_baggage_meta() }}']));
        $environment->addExtension(new MyTraceLightExtension());

        $propagationContext = PropagationContext::fromDefaults();
        $propagationContext->setTraceId(new TraceId('566e3688a61d4bc888951642d6f14a19'));

        $client = $this->createMock(ClientInterface::class);
        $client->expects($this->atLeastOnce())
            ->method('getOptions')
            ->willReturn(new Options([
                'traces_sample_rate' => 1.0,
                'release' => '1.0.0',
                'environment' => 'development',
            ]));

        $hub = new Hub($client, new Scope($propagationContext));

        MyTraceLightSdk::setCurrentHub($hub);

        $this->assertSame(\sprintf('<meta name="baggage" content="%s" />', $propagationContext->toBaggage()), $environment->render('foo.twig'));
    }

    public function testBaggageMetaFunctionWithActiveSpan(): void
    {
        $environment = new Environment(new ArrayLoader(['foo.twig' => '{{ mytracelight_baggage_meta() }}']));
        $environment->addExtension(new MyTraceLightExtension());

        $client = $this->createMock(ClientInterface::class);
        $client->expects($this->atLeastOnce())
            ->method('getOptions')
            ->willReturn(new Options([
                'traces_sample_rate' => 1.0,
                'release' => '1.0.0',
                'environment' => 'development',
            ]));

        $hub = new Hub($client);

        MyTraceLightSdk::setCurrentHub($hub);

        $transaction = new Transaction(new TransactionContext());
        $transaction->setTraceId(new TraceId('a3c01c41d7b94b90aee23edac90f4319'));

        $hub->setSpan($transaction);

        $this->assertSame(\sprintf('<meta name="baggage" content="%s" />', $transaction->toBaggage()), $environment->render('foo.twig'));
    }

    public function testMetaFunctionsPreserveRegularPropagatedSdkValues(): void
    {
        $environment = new Environment(new ArrayLoader([
            'foo.twig' => '{{ mytracelight_trace_meta() }}{{ mytracelight_baggage_meta() }}',
        ]));
        $environment->addExtension(new MyTraceLightExtension());

        $client = $this->createMock(ClientInterface::class);
        $client->expects($this->atLeastOnce())
            ->method('getOptions')
            ->willReturn(new Options([
                'traces_sample_rate' => 1.0,
                'release' => '1.0.0',
                'environment' => 'development',
            ]));

        $hub = new Hub($client);

        MyTraceLightSdk::setCurrentHub($hub);

        $context = continueTrace(
            'a3c01c41d7b94b90aee23edac90f4319-e69c2aef0ec34f2a-1',
            'mytracelight-trace_id=a3c01c41d7b94b90aee23edac90f4319,mytracelight-public_key=public,mytracelight-sample_rate=1,mytracelight-release=1.0.0,mytracelight-environment=development'
        );

        $transaction = $hub->startTransaction($context);
        $hub->setSpan($transaction);

        $this->assertSame(
            \sprintf('<meta name="mytracelight-trace" content="%s" />', $transaction->toTraceparent()) .
            \sprintf('<meta name="baggage" content="%s" />', $transaction->toBaggage()),
            $environment->render('foo.twig')
        );
    }

    public function testBaggageMetaFunctionWithPropagatedBaggage(): void
    {
        $environment = new Environment(new ArrayLoader(['foo.twig' => '{{ mytracelight_baggage_meta() }}']));
        $environment->addExtension(new MyTraceLightExtension());

        $client = $this->createMock(ClientInterface::class);
        $client->expects($this->atLeastOnce())
            ->method('getOptions')
            ->willReturn(new Options([
                'traces_sample_rate' => 1.0,
            ]));

        $hub = new Hub($client);

        MyTraceLightSdk::setCurrentHub($hub);

        $context = continueTrace(
            '566e3688a61d4bc888951642d6f14a19-566e3688a61d4bc8-1',
            'mytracelight-environment=x"><script>alert(1)</script>&foo=\'bar\''
        );

        $hub->setSpan($hub->startTransaction($context));

        $this->assertSame(
            '<meta name="baggage" content="mytracelight-environment=x%22%3E%3Cscript%3Ealert%281%29%3C%2Fscript%3E%26foo%3D%27bar%27,mytracelight-sample_rate=1" />',
            $environment->render('foo.twig')
        );
    }

    private static function isTwigBundlePackageInstalled(): bool
    {
        return class_exists(TwigBundle::class);
    }
}
