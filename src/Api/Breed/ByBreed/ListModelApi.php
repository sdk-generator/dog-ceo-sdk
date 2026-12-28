<?php
declare(strict_types=1);

namespace DogCeoSDK\Api\Breed\ByBreed;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ListModelApi extends DogCeoSDK
{
    public static function getByBreed(
        string $breed,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breed/{breed}/list',
            path: new UriParams(['breed' => $breed]),
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
