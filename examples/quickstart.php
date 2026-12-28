<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \DogCeoSDK\Api\Breeds\Image\RandomApi;
use \SDKRuntime\Connector;

$connector = new Connector(RandomApi::SERVERS[0]['url'], http_errors: true);

$image = RandomApi::get(connector: $connector);
echo $image->message, "\n";
