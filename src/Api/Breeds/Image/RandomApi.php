<?php
declare(strict_types=1);

namespace DogCeoSDK\Api\Breeds\Image;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RandomApi extends DogCeoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breeds/image/random',
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByCount(
        int $count,
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breeds/image/random/{count}',
            path: new UriParams(['count' => $count]),
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
