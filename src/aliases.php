<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle;

use Doctrine\DBAL\Result;
use Doctrine\DBAL\VersionAwarePlatformDriver;
use MyTraceLight\MyTraceLightBundle\Tracing\Cache\TraceableCacheAdapter;
use MyTraceLight\MyTraceLightBundle\Tracing\Cache\TraceableCacheAdapterForV2;
use MyTraceLight\MyTraceLightBundle\Tracing\Cache\TraceableCacheAdapterForV3;
use MyTraceLight\MyTraceLightBundle\Tracing\Cache\TraceableTagAwareCacheAdapter;
use MyTraceLight\MyTraceLightBundle\Tracing\Cache\TraceableTagAwareCacheAdapterForV2;
use MyTraceLight\MyTraceLightBundle\Tracing\Cache\TraceableTagAwareCacheAdapterForV3;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriver;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnection;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionFactory;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionFactoryForV2V3;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionFactoryForV4;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionForV2V3;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverConnectionForV4;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverForV2;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverForV3;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingDriverForV4;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingStatement;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingStatementForV2;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingStatementForV3;
use MyTraceLight\MyTraceLightBundle\Tracing\Doctrine\DBAL\TracingStatementForV4;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableHttpClient;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableHttpClientForV4;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableHttpClientForV5;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableHttpClientForV6;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableResponse;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableResponseForV4;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableResponseForV5;
use MyTraceLight\MyTraceLightBundle\Tracing\HttpClient\TraceableResponseForV6;
use Symfony\Component\Cache\Adapter\AdapterInterface;
use Symfony\Component\Cache\DoctrineProvider;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Response\StreamableInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

if (interface_exists(AdapterInterface::class)) {
    if (!class_exists(DoctrineProvider::class, false) && version_compare(\PHP_VERSION, '8.0.0', '>=')) {
        if (!class_exists(TraceableCacheAdapter::class, false)) {
            if (interface_exists('Symfony\\Contracts\\Cache\\NamespacedPoolInterface')) {
                class_alias('MyTraceLight\\MyTraceLightBundle\\Tracing\\Cache\\TraceableCacheAdapterForV3WithNamespace', TraceableCacheAdapter::class);
            } else {
                class_alias(TraceableCacheAdapterForV3::class, TraceableCacheAdapter::class);
            }
        }

        if (!class_exists(TraceableTagAwareCacheAdapter::class, false)) {
            if (interface_exists('Symfony\\Contracts\\Cache\\NamespacedPoolInterface')) {
                class_alias('MyTraceLight\\MyTraceLightBundle\\Tracing\\Cache\\TraceableTagAwareCacheAdapterForV3WithNamespace', TraceableTagAwareCacheAdapter::class);
            } else {
                class_alias(TraceableTagAwareCacheAdapterForV3::class, TraceableTagAwareCacheAdapter::class);
            }
        }
    } else {
        if (!class_exists(TraceableCacheAdapter::class, false)) {
            class_alias(TraceableCacheAdapterForV2::class, TraceableCacheAdapter::class);
        }

        if (!class_exists(TraceableTagAwareCacheAdapter::class, false)) {
            class_alias(TraceableTagAwareCacheAdapterForV2::class, TraceableTagAwareCacheAdapter::class);
        }
    }
}

if (!class_exists(TracingStatement::class)) {
    if (class_exists(Result::class) && !interface_exists(VersionAwarePlatformDriver::class)) {
        class_alias(TracingStatementForV4::class, TracingStatement::class);
        class_alias(TracingDriverForV4::class, TracingDriver::class);
        class_alias(TracingDriverConnectionForV4::class, TracingDriverConnection::class);
        class_alias(TracingDriverConnectionFactoryForV4::class, TracingDriverConnectionFactory::class);
    } elseif (class_exists(Result::class)) {
        class_alias(TracingStatementForV3::class, TracingStatement::class);
        class_alias(TracingDriverForV3::class, TracingDriver::class);
        class_alias(TracingDriverConnectionForV2V3::class, TracingDriverConnection::class);
        class_alias(TracingDriverConnectionFactoryForV2V3::class, TracingDriverConnectionFactory::class);
    } elseif (interface_exists(Result::class)) {
        class_alias(TracingStatementForV2::class, TracingStatement::class);
        class_alias(TracingDriverForV2::class, TracingDriver::class);
        class_alias(TracingDriverConnectionForV2V3::class, TracingDriverConnection::class);
        class_alias(TracingDriverConnectionFactoryForV2V3::class, TracingDriverConnectionFactory::class);
    }
}

if (!class_exists(TraceableResponse::class) && class_exists(HttpClient::class)) {
    if (!interface_exists(StreamableInterface::class)) {
        class_alias(TraceableResponseForV4::class, TraceableResponse::class);
        class_alias(TraceableHttpClientForV4::class, TraceableHttpClient::class);
    } elseif (method_exists(HttpClientInterface::class, 'withOptions')) {
        class_alias(TraceableResponseForV6::class, TraceableResponse::class);
        class_alias(TraceableHttpClientForV6::class, TraceableHttpClient::class);
    } else {
        class_alias(TraceableResponseForV5::class, TraceableResponse::class);
        class_alias(TraceableHttpClientForV5::class, TraceableHttpClient::class);
    }
}
