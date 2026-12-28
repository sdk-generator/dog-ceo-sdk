# Changelog

## [0.5.0] — 2026-12-28

- **Breaking change.** Regenerate [all 11 operations](docs/OPERATIONS.md#operation-index) with SDK Generator 6.0.0. This release requires SDK Runtime 5, SDK Client 0.2 and Typed Array 2.
- Replace the previous configuration with `SDKRuntime\Connector` and import resources from `DogCeoSDK\Api`. See the [quick start](README.md#quick-start) and [upgrade notes](README.md#upgrading-from-040).
- Update [DTO imports](docs/OPERATIONS.md#dto-imports). Named types follow the schema and inline types follow the route.
- Use the generated `Api` classes with a `Connector`. Pass grouped path variables in `SubBreedPath` and catch `SDKRuntime\ApiException` for unknown breeds. See the [Runtime 5 breed and sub-breed example](docs/OPERATIONS.md#operation-example).

## [0.4.0]

Regenerated the 11 operations from the same recorded contract with sdk-generator 4.0.0. Requires `sdk-generator/sdk-runtime ^3.0.0` and `sdk-generator/typed-array ^1.5.0`.

Operations with multiple path parameters now require those values in the `PathParams` constructor, for example `new SubBreed(breed: 'hound', subBreed: 'afghan')`. Calls with a single path value still pass it as a scalar. See the [operations catalog](docs/OPERATIONS.md).

## [0.3.0] — 2026-12-08

Regenerated from the same API contract with sdk-generator 3.0.0 and requires `sdk-generator/sdk-runtime ^2.1.0`. Operations now take separate body, query, header and cookie arguments where the contract declares them. Review signatures and generated input classes when upgrading. The [input migration guide](https://github.com/sdk-generator/sdk-generator/blob/v3.0.0/docs/SEPARATE_INPUTS.md) lists the new locations and examples.

## [0.2.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`DogCeoSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.1.1] — 2026-12-03

New package name: `sdk-generator/dog-ceo-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/dog-ceo-sdk`. The package declares `replace: dmorenof/dog-ceo-sdk`, and `dmorenof/dog-ceo-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `b529879`, the work that adds HAR input for real APIs) on sdk-runtime ^1.14.1. Generated from an HTTP Archive of 19 real calls (`contract/dog-ceo.har`). Checked by static analysis (PHPStan at the maximum level) and by reading the recorded answers back through the SDK.
