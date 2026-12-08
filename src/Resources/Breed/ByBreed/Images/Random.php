<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breed\ByBreed\Images;

final class Random extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breed/{breed}/images/random',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breed/{breed}/images/random
     */
    public function get(string $breed): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['breed' => $breed]);
        return $result;
    }

    private const array GET_BY_COUNT = [
        'method' => 'GET',
        'path' => '/breed/{breed}/images/random/{count}',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breed/{breed}/images/random/{count}
     */
    public function getByCount(\DogCeoSDK\PathParams\Breed\ByBreed\Images\Random\ByCount $identifier): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_COUNT), path: $identifier);
        return $result;
    }
}
