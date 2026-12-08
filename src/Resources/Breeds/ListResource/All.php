<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breeds\ListResource;

final class All extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breeds/list/all',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breeds/list/all
     */
    public function get(): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
