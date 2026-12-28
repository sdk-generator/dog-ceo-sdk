<?php
declare(strict_types=1);

namespace DogCeoSDK\Api\Breed\ByBreed\BySubBreed\Images;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random as DTOsRandom;
use \DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images\Random;
use \DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images\Random\ByCount;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RandomApi extends DogCeoSDK
{
    public static function getByBreedAndSubBreed(
        Random $path,
        ?Connector $connector = null,
    ): DTOsRandom {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/{subBreed}/images/random',
            path: $path,
            auth: [],
            responses: [200 => DTOsRandom::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByBreedAndSubBreedAndCount(
        ByCount $path,
        ?Connector $connector = null,
    ): DTOsRandom {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/{subBreed}/images/random/{count}',
            path: $path,
            auth: [],
            responses: [200 => DTOsRandom::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
