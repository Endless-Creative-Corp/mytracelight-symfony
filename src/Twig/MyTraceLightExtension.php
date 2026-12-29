<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Twig;

use MyTraceLight\State\HubInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

use function MyTraceLight\getBaggage;
use function MyTraceLight\getTraceparent;

final class MyTraceLightExtension extends AbstractExtension
{
    /**
     * @param HubInterface $hub The current hub
     *
     * @phpstan-ignore-next-line The hub is no longer used but is kept for backward compatibility of the constructor
     */
    public function __construct(?HubInterface $hub = null)
    {
    }

    /**
     * {@inheritdoc}
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('mytracelight_trace_meta', [$this, 'getTraceMeta'], ['is_safe' => ['html']]),
            new TwigFunction('mytracelight_w3c_trace_meta', [$this, 'getW3CTraceMeta'], ['is_safe' => ['html']]),
            new TwigFunction('mytracelight_baggage_meta', [$this, 'getBaggageMeta'], ['is_safe' => ['html']]),
        ];
    }

    /**
     * Returns an HTML meta tag named `mytracelight-trace`.
     */
    public function getTraceMeta(): string
    {
        return \sprintf('<meta name="mytracelight-trace" content="%s" />', self::escapeAttributeValue(getTraceparent()));
    }

    /**
     * Returns an HTML meta tag named `traceparent`.
     *
     * @deprecated since version 5.3. To be removed in version 6.0.
     */
    public function getW3CTraceMeta(): string
    {
        return '';
    }

    /**
     * Returns an HTML meta tag named `baggage`.
     */
    public function getBaggageMeta(): string
    {
        return \sprintf('<meta name="baggage" content="%s" />', self::escapeAttributeValue(getBaggage()));
    }

    private static function escapeAttributeValue(string $value): string
    {
        return htmlspecialchars($value, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8');
    }
}
