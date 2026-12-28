<?php
declare(strict_types=1);

namespace DogCeoSDK;

use \InvalidArgumentException;
use \LogicException;
use \SDKRuntime\{ApiClient, Connector};

abstract class DogCeoSDK
{
    use ApiClient;

    public const array SERVERS = [
        [
            'url' => 'https://dog.ceo/api',
        ],
    ];

    final protected static function connection(?Connector $connector, string|int|null $server = null): Connector
    {
        $connector ??= static::$connector ?? throw new LogicException('Connect the SDK first.');
        if ($server !== null) {
            $connector = $connector->server($server);
        }
        if (!$connector->http_errors) {
            throw new InvalidArgumentException('Use http_errors: true to receive typed HTTP errors.');
        }
        return $connector;
    }
}
