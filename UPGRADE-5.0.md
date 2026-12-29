# Upgrade 4.x to 5.0

This version adds support for the underlying [MyTraceLight PHP SDK v4.0](https://github.com/Endless-Creative-Corp/mytracelight-php).
Please refer to the PHP SDK [mytracelight-php/UPGRADE-4.0.md](https://github.com/Endless-Creative-Corp/mytracelight-php/blob/main/UPGRADE-4.0.md) guide for a complete list of breaking changes.

- This version exclusively uses the [envelope endpoint](https://develop.sentry.dev/sdk/envelopes/) to send event data to MyTraceLight.

  If you are using [mytracelight.my.id](https://mytracelight.my.id), no action is needed.
  If you are using an on-premise/self-hosted installation of MyTraceLight, the minimum requirement is now version `>= v20.6.0`.

- You need to have `ext-curl` installed to use the SDK.

- The `IgnoreErrorsIntegration` integration was removed. Use the `ignore_exceptions` option instead.
  Previously, both `Symfony\Component\ErrorHandler\Error\FatalError` and `Symfony\Component\Debug\Exception\FatalErrorException` were ignored by default.
  To continue ignoring these exceptions, make the following changes to your `config/packages/mytracelight.yaml` file:

  ```yaml
  // config/packages/mytracelight.yaml

  mytracelight:
    options:
      ignore_exceptions:
        - 'Symfony\Component\ErrorHandler\Error\FatalError'
        - 'Symfony\Component\Debug\Exception\FatalErrorException'
  ```

  This option performs an [`is_a`](https://www.php.net/manual/en/function.is-a.php) check now, so you can also ignore more generic exceptions.

- Removed support for `guzzlehttp/psr7: ^1.8.4`.

- The `RequestFetcher` now relies on `guzzlehttp/psr7: ^2.1.1`.

- Continue traces from the W3C `traceparent` request header.
- Inject the W3C `traceparent` header on outgoing HTTP client calls.
- Added `MyTraceLight\MyTraceLightBundle\Twig\MyTraceLightExtension::getW3CTraceMeta()`. 

- The new default value for the `mytracelight.options.trace_propagation_targets` option is now `null`. To not attach any headers to outgoing requests, set this option to `[]`.

- Added the `mytracelight.options.enable_tracing` option.
- Added the `mytracelight.options.attach_metric_code_locations` option.
- Added the `mytracelight.options.spotlight` option.
- Added the `mytracelight.options.spotlight_url` option.
- Added the `mytracelight.options.transport` option.
- Added the `mytracelight.options.http_client` option.
- Added the `mytracelight.options.http_proxy_authentication` option.
- Added the `mytracelight.options.http_ssl_verify_peer` option.
- Added the `mytracelight.options.http_compression` option.

- Removed the `mytracelight.transport_factory` option. Use `mytracelight.options.transport` to use a custom transport.
- Removed the `mytracelight.options.send_attempts` option. You may use a custom transport if you rely on this behaviour.
- Removed the `mytracelight.options.enable_compression` option. Use `mytracelight.options.http_compression` instead.

- Removed `MyTraceLight\MyTraceLightBundle\Transport\TransportFactory`.
- Removed `MyTraceLight\State\HubInterface\MyTraceLight\State\HubInterface`.
