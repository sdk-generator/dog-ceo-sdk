# Dog CEO SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/dog-ceo-sdk.svg)](https://packagist.org/packages/sdk-generator/dog-ceo-sdk)

**Dog breeds and pictures from the Dog API as typed PHP, generated from a recorded browser session.**

All breeds and sub-breeds, and random or full lists of pictures for any breed, from the [Dog API](https://dog.ceo/dog-api/). Free, no key.

> Unofficial. Not affiliated with, endorsed by or supported by Dog CEO or the Dog API. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/dog-ceo-sdk:^0.5.0"
```

## Quick start

Fetch a random dog image URL. The public endpoint requires no API key.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \DogCeoSDK\Api\Breeds\Image\RandomApi;
use \SDKRuntime\Connector;

$connector = new Connector(RandomApi::SERVERS[0]['url'], http_errors: true);

$image = RandomApi::get(connector: $connector);
echo $image->message, "\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 11 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/dog-ceo-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `DogCeoSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\DogCeoSDK\DogCeoSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

See the [sub-breed example](docs/OPERATIONS.md#operation-example) for a request with two path parameters.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

11 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `breed` | 7 |
| `breeds` | 4 |

## Good to know

- Every answer is `{"message": ..., "status": "success"}`; `message` is a picture URL, a list of them or the breed map, depending on the call.
- Generated from what the capture shows: an endpoint not used in it is not in the SDK.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://dog.ceo/dog-api/documentation/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
