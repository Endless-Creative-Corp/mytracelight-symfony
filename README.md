# MyTraceLight SDK for Symfony

Symfony bundle for [MyTraceLight](https://mytracelight.my.id), built on top of the
[MyTraceLight PHP SDK](https://github.com/Endless-Creative-Corp/mytracelight-php).

## Getting Started

### Install

The packages are not published on Packagist; add the Git repositories to your
application's `composer.json` first:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/Endless-Creative-Corp/mytracelight-php.git"},
    {"type": "vcs", "url": "https://github.com/Endless-Creative-Corp/mytracelight-symfony.git"}
]
```

```bash
composer require mytracelight/mytracelight-symfony:5.17.x-dev mytracelight/mytracelight:4.40.x-dev
```

Register the bundle (Symfony Flex does not know it):

```php
// config/bundles.php
return [
    // ...
    MyTraceLight\MyTraceLightBundle\MyTraceLightBundle::class => ['all' => true],
];
```

### Configure

Add the DSN to your `.env` file and reference it from `config/packages/mytracelight.yaml`.

```
MYTRACELIGHT_DSN="https://public@mytracelight.example.com/1"
```

```yaml
mytracelight:
    dsn: '%env(MYTRACELIGHT_DSN)%'
```

### Usage

```php
use function MyTraceLight\captureException;

try {
    $this->functionThatMayFail();
} catch (\Throwable $exception) {
    captureException($exception);
}
```

## Resources

- [Documentation](https://app.mytracelight.my.id/docs)
- [Issues](https://github.com/Endless-Creative-Corp/mytracelight-symfony/issues)

## License

Licensed under the MIT License. See LICENSE for copyright notices.
