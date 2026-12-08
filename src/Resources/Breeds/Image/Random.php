<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breeds\Image;

final class Random extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breeds/image/random',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breeds/image/random
     */
    public function get(): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }

    private const array GET_BY_COUNT = [
        'method' => 'GET',
        'path' => '/breeds/image/random/{count}',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breeds/image/random/{count}
     */
    public function getByCount(int $count): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_COUNT), path: ['count' => $count]);
        return $result;
    }
}
