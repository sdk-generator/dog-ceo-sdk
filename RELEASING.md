# Releasing Dog CEO SDK

**Status:** the root `VERSION` file records the release version.

- Package: https://packagist.org/packages/sdk-generator/dog-ceo-sdk
- Default branch: `master` (to be protected, with the required checks `test` and `validate`)
- PHP: `^8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source description: see `contract/SOURCE.md` for where it comes from and what was corrected
- Automated tests do not call the live service.

## Requirements

- Generate `src/` with [SDK Generator 6.0.0](https://github.com/sdk-generator/sdk-generator/tree/v6.0.0) from the pinned contract. Confirm that `sdk-generator/sdk-runtime ^5.0`, `sdk-generator/sdk-client ^0.2.0` and `sdk-generator/typed-array ^2.0` are available from Packagist.

## Regenerating

Run this from the SDK repository. The generated source replaces the previous source tree.

```bash
generator=$(mktemp -d)
output=$(mktemp -d)
git clone --branch v6.0.0 --depth 1 https://github.com/sdk-generator/sdk-generator "$generator"
composer --working-dir="$generator" install
php "$generator/bin/generate-sdk.php" contract/dog-ceo.har "$output" DogCeoSDK sdk-generator/dog-ceo-sdk
rsync -a --delete "$output/src/" src/
composer install
composer test
composer analyse
```

## Publishing

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.
The workflow `.github/workflows/release.yml` runs automatically when a change to `VERSION` reaches `master`. It can also be run manually from `master`. For a new tag, it validates the manifest, installs dependencies, checks syntax, runs PHPUnit and audits dependencies. It then creates the immutable tag `vX.Y.Z` and the GitHub Release. Check the release workflow, tag and Packagist entry, then install the exact SDK version in a clean Composer project.
