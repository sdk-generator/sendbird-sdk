# Sendbird SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/sendbird-sdk.svg)](https://packagist.org/packages/sdk-generator/sendbird-sdk)

**Sendbird Chat platform API (users, channels, messages, moderation) as typed PHP.**

Manage users, group and open channels, messages, moderation, bots and announcements from your server with typed calls generated from Sendbird's Platform API contract.

> Unofficial. Not affiliated with, endorsed by or supported by Sendbird. See [NOTICE.md](NOTICE.md).

## Install

Version `0.6.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/sendbird-sdk:^0.6.0"
```

## Quick start

Look up daily active users for one application. Use the application ID in the host and the API token in the request header. Set `SENDBIRD_APP_ID` and `SENDBIRD_API_TOKEN` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Api\V3\Applications\DauApi;
use \SendbirdSDK\Headers\V3\Applications\Dau\Get as ActivityHeaders;

$app = getenv('SENDBIRD_APP_ID') ?: throw new RuntimeException('Set SENDBIRD_APP_ID.');
$token = getenv('SENDBIRD_API_TOKEN') ?: throw new RuntimeException('Set SENDBIRD_API_TOKEN.');
$connector = new Connector(
    DauApi::SERVERS[0]['url'],
    http_errors: true,
    variables: new UriParams(['app_id' => $app]),
);

$headers = new ActivityHeaders(['api-token' => $token]);
$activity = DauApi::get(headers: $headers, connector: $connector);
echo $activity->dau, " daily active users\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 92 calls and their signatures.

## Upgrading from 0.5.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/sendbird-sdk/blob/v0.5.0/README.md) covers the earlier release.

- Import resources from `SendbirdSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\SendbirdSDK\SendbirdSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

92 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `users` | 34 |
| `group_channels` | 21 |
| `bots` | 9 |
| `open_channels` | 9 |
| `messages` | 9 |
| `metadata` | 4 |
| `applications` | 2 |
| `push` | 2 |
| `announcements` | 1 |
| `migration` | 1 |

## Good to know

- Sendbird publishes official libraries; this one is generated and unofficial.
- The contract had defects the generator repaired (see NOTICE.md).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://sendbird.com/docs/chat/platform-api)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
