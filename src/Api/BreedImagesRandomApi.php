<?php
declare(strict_types=1);

namespace DogCeoSDK\Api;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random;
use \DogCeoSDK\Path\{BreedCountPath, BreedCountSubBreedPath, BreedSubBreedPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BreedImagesRandomApi extends DogCeoSDK
{
    public static function getByBreed(
        string $breed,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/images/random',
            path: new UriParams(['breed' => $breed]),
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByBreedAndCount(
        BreedCountPath $path,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/images/random/{count}',
            path: $path,
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByBreedAndSubBreed(
        BreedSubBreedPath $path,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/{subBreed}/images/random',
            path: $path,
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByBreedAndSubBreedAndCount(
        BreedCountSubBreedPath $path,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/{subBreed}/images/random/{count}',
            path: $path,
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
