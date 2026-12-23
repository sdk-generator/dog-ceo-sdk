# Dog CEO SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/dog-ceo-sdk.svg)](https://packagist.org/packages/sdk-generator/dog-ceo-sdk)

**Dog breeds and pictures from the Dog API as typed PHP, generated from a recorded browser session.**

All breeds and sub-breeds, and random or full lists of pictures for any breed, from the [Dog API](https://dog.ceo/dog-api/). Free, no key.

> Unofficial. Not affiliated with, endorsed by or supported by Dog CEO or the Dog API. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

Import [`Random`](docs/OPERATIONS.md#dto-imports) from `DogCeoSDK\DTOs`.

See the [Runtime 4 breed and sub-breed example](docs/OPERATIONS.md#runtime-4-preview) for this branch. The rest of this guide describes version 0.4.0 on Runtime 3.

## Why this SDK

- **Generated from real traffic.** The Dog API publishes no machine-readable description; the generator read an HTTP Archive of real calls and found the breed, the sub-breed and the count in the paths (`/breed/{breed}/{subBreed}/images/random/{count}`).
- Free API without a key: install and call.
- **Generated from a recorded browser session (HAR), never edited by hand.** `src/` is produced by [sdk-generator](https://github.com/sdk-generator/sdk-generator) from the HTTP Archive (HAR) of real calls described in [contract/SOURCE.md](contract/SOURCE.md), on top of the shared [sdk-runtime](https://github.com/sdk-generator/sdk-runtime): when the source changes you regenerate, you do not patch.
- **Typed end to end.** The 11 operations take typed path parameters and return an answer DTO with a `message` and `status`. The message holds a URL, a list of URLs or a breed map depending on the operation.
- **One way to fail.** An HTTP answer the contract does not declare as success is an `ApiException` that keeps the raw response and, when the API documents it, the decoded error as a model. Network failures keep their own type.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or a later PHP 8 release.

```bash
composer require sdk-generator/dog-ceo-sdk
```

## Quick start

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use DogCeoSDK\Breed\ByBreed\BySubBreed\Images\Random as SubBreedRandom;
use DogCeoSDK\Breed\ByBreed\Images;
use DogCeoSDK\Breeds\Image\Random;
use DogCeoSDK\Configuration;
use DogCeoSDK\DogCeoSDK;
use DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random as SubBreed;

DogCeoSDK::configure(new Configuration());

echo json_encode(Random::getByCount(3)->message), "\n";       // three random pictures
echo json_encode(Images::get('hound')->message), "\n";        // every hound picture

$afghan = new SubBreed(breed: 'hound', subBreed: 'afghan');
echo json_encode(SubBreedRandom::get($afghan)->message), "\n";  // one Afghan hound
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in [docs/OPERATIONS.md](docs/OPERATIONS.md).

Required path values are passed to the `PathParams` constructor for operations with multiple path parameters. Operations with one path parameter accept its scalar value. See the [operations catalog](docs/OPERATIONS.md) for each signature.

## What it covers

11 operations. The biggest areas:

| Area | Operations |
| --- | --- |
| `breed` | 7 |
| `breeds` | 4 |

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

`Configuration` is the only place to set anything: `baseUrl`, `securityCredentials`, `headers`, `timeout`, `connectTimeout`, `retryPolicy`, `redirectPolicy`, `middleware`, `httpClient` (any PSR-18 client), `serverVariables`. Use `Client::connect($configuration)` instead of the static facades when you need several independent connections.

## Good to know

- Every answer is `{"message": ..., "status": "success"}`; `message` is a picture URL, a list of them or the breed map, depending on the call.
- Generated from what the capture shows: an endpoint not used in it is not in the SDK.
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://dog.ceo/dog-api/documentation/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
