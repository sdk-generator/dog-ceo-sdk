<?php
declare(strict_types=1);

namespace DogCeoSDK\Api\Breed\ByBreed;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random;
use \DogCeoSDK\DTOs\Breed\ByBreed\Images\Get\Response404;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ImagesApi extends DogCeoSDK
{
    public static function getByBreed(
        string $breed,
        ?Connector $connector = null,
    ): Random {
        /** @var Random $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/images',
            path: new UriParams(['breed' => $breed]),
            auth: [],
            responses: [200 => Random::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
