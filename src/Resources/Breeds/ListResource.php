<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breeds;

final class ListResource extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breeds/list',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breeds/list
     */
    public function get(): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
