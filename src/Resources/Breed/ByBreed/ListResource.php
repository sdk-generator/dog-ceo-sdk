<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breed\ByBreed;

final class ListResource extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breed/{breed}/list',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breed/{breed}/list
     */
    public function get(string $breed): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['breed' => $breed]);
        return $result;
    }
}
