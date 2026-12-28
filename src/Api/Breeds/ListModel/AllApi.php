<?php
declare(strict_types=1);

namespace DogCeoSDK\Api\Breeds\ListModel;

use \UnexpectedValueException;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\DTOs\Random;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AllApi extends DogCeoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Random {
        return self::call(
            method: Methods::GET,
            uri: '/breeds/list/all',
            auth: [],
            responses: [200 => Random::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
