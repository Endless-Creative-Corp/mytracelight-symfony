# Upgrade 3.x to 4.0

- Bumped the required version of `mytracelight/mytracelight` to `^3.0`: this version relies on the [envelope endpoint](https://develop.sentry.dev/sdk/envelopes/); if you are
using an on-premise installation it requires MyTraceLight version `>= v20.6.0` to work; if you are using [mytracelight.my.id](https://mytracelight.my.id) nothing will change and no action is needed. For further details read the [UPGRADE-3.0.md](https://github.com/Endless-Creative-Corp/mytracelight-php/blob/main/UPGRADE-3.0.md) document of `mytracelight/mytracelight`.
- Added the `$hub` argument to the constructor of the `SubRequestListener` class.
- Renamed the `ConsoleListener` class to `ConsoleCommandListener`.
- Renamed the `ConsoleListener::onConsoleCommand` method to `ConsoleCommandListener::handleConsoleCommandEvent`.
- Renamed the `ErrorListener::onException` method to `ErrorListener::handleExceptionEvent`.
- Removed the `ErrorListener::onKernelException` method.
- Removed the `ErrorListener::onConsoleError` method.
- Renamed the `RequestListener::onKernelRequest` method to `RequestListener::handleKernelRequestEvent`.
- Renamed the `RequestListener::onKernelController` method to `RequestListener::handleKernelControllerEvent`.
- Renamed the `SubRequestListener::onKernelRequest` method to `SubRequestListener::handleKernelRequestEvent`.
- Renamed the `SubRequestListener::onKernelFinishRequest` method to `SubRequestListener::handleKernelFinishRequestEvent`.
- Removed the `MyTraceLight\FlushableClientInterface` service alias.
- Removed the `mytracelight.listener_priorities` configuration option.

  Before:

  ```yaml
  mytracelight:
      listener_priorities:
          request: 10
  ```

  After:

  ```php
  use MyTraceLight\MyTraceLightBundle\EventListener\RequestListener;
  use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
  use Symfony\Component\DependencyInjection\ContainerBuilder;
  use Symfony\Component\HttpKernel\KernelEvents;

  final class ChangeMyTraceLightListenerPriorityPass implements CompilerPassInterface
  {
      public function process(ContainerBuilder $container)
      {
          $definition = $container->getDefinition(RequestListener::class);
          $definitionTags = $definition->getTags();

          foreach ($definitionTags['kernel.event_listener'] as &$tags) {
              if (KernelEvents::REQUEST === $tags['event']) {
                  $tags['priority'] = 10;
              }
          }

          $definition->setTags($definitionTags);
      }
  }
  ```

- Removed the `mytracelight.options.excluded_exceptions` configuration option.

  Before:

  ```yaml
  mytracelight:
      options:
          excluded_exceptions:
              - RuntimeException
  ```

  After:

  ```yaml
  mytracelight:
      options:
          integrations:
              - 'MyTraceLight\Integration\IgnoreErrorsIntegration'
  
  services:
      MyTraceLight\Integration\IgnoreErrorsIntegration:
          arguments:
              $options:
                  ignore_exceptions:
                      - RuntimeException
  ```

- Changed the priority of the `ConsoleCommandListener::handleConsoleErrorEvent` listener to `-64`.
- Changed the priority of the `ConsoleCommandListener::::handleConsoleCommandEvent` listener to `128`.
- Changed the priority of the `MessengerListener::handleWorkerMessageFailedEvent` listener to `50`.
- Changed the priority of the `RequestListener::handleKernelRequestEvent` listener to `5`.
- Changed the priority of the `RequestListener::handleKernelControllerEvent` listener to `10`.
- Changed the priority of the `SubRequestListener::handleKernelRequestEvent` listener to `3`.
- Changed the priority of the `SubRequestListener::handleKernelFinishRequestEvent` listener to `5`.
- Changed the type of the `mytracelight.options.before_send` configuration option from `scalar` to `string`. The value must always be the name of the container service to call without the `@` prefix.

  Before

  ```yaml
  mytracelight:
      options:
          before_send: '@app.mytracelight.before_send'
  ```

  ```yaml
  mytracelight:
      options:
          before_send: 'App\MyTraceLight\BeforeSend::__invoke'
  ```

  ```yaml
  mytracelight:
      options:
          before_send: ['App\MyTraceLight\BeforeSend', '__invoke']
  ```

  After

  ```yaml
  mytracelight:
      options:
          before_send: 'app.mytracelight.before_send'
  ```

- Changed the type of the `mytracelight.options.before_breadcrumb` configuration option from `scalar` to `string`. The value must always be the name of the container service to call without the `@` prefix.

  Before

  ```yaml
  mytracelight:
      options:
          before_breadcrumb: '@app.mytracelight.before_breadcrumb'
  ```

  ```yaml
  mytracelight:
      options:
          before_breadcrumb: 'App\MyTraceLight\BeforeBreadcrumb::__invoke'
  ```

  ```yaml
  mytracelight:
      options:
          before_breadcrumb: ['App\MyTraceLight\BeforeBreadcrumb', '__invoke']
  ```

  After

  ```yaml
  mytracelight:
      options:
          before_breadcrumb: 'app.mytracelight.before_breadcrumb'
  ```

- Changed the type of the `mytracelight.options.class_serializers` configuration option from an array of `scalar` values to an array of `string` values. The value must always be the name of the container service to call without the `@` prefix.

  Before

  ```yaml
  mytracelight:
      options:
          class_serializers:
              App\FooClass: '@app.mytracelight.foo_class_serializer'
  ```

  ```yaml
  mytracelight:
      options:
          class_serializers:
              App\FooClass: 'App\MyTraceLight\FooClassSerializer::__invoke'
  ```

  ```yaml
  mytracelight:
      options:
          class_serializers:
              App\FooClass: ['App\MyTraceLight\FooClassSerializer', 'invoke']
  ```

  After

  ```yaml
  mytracelight:
      options:
          class_serializers:
              App\FooClass: 'app.mytracelight.foo_class_serializer'
  ```

- Changed the type of the `mytracelight.options.integrations` configuration option from an array of `scalar` values to an array of `string` values. The value must always be the name of the container service to call without the `@` prefix.

  Before

  ```yaml
  mytracelight:
      options:
          integrations:
              - '@app.mytracelight.foo_integration'
  ```

  After

  ```yaml
  mytracelight:
      options:
          integrations:
              - 'app.mytracelight.foo_integration'
  ```

- Removed the `ClientBuilderConfigurator` class.
- Removed the `MyTraceLightBundle::getSdkVersion()` method.
- Removed the `MyTraceLightBundle::getCurrentHub()` method, use `MyTraceLightSdk::getCurrentHub()` instead.
- Removed the `MyTraceLight\ClientBuilderInterface` and `MyTraceLight\Options` services.
- Refactorized the `ErrorTypesParser` class and made it `@internal`.
- Removed the `mytracelight.monolog` configuration option.

  Before

  ```yaml
  mytracelight:
      monolog:
          level: !php/const Monolog\Logger::ERROR
          bubble: false
          error_handler:
              enabled: true
  ```

  After

  ```yaml
  services:
      MyTraceLight\Monolog\Handler:
          arguments:
              $hub: '@MyTraceLight\State\HubInterface'
              $level: !php/const Monolog\Logger::ERROR
              $bubble: false
  ```
