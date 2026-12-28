<?php
declare(strict_types=1);

namespace DogCeoSDK\Api\Breed\ByBreed\BySubBreed;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random;
use \DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImagesApi extends DogCeoSDK
{
    public static function getByBreedAndSubBreed(
        Images $path,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/{subBreed}/images',
            path: $path,
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
