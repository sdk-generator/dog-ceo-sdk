<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breed\ByBreed;

final class Images extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breed/{breed}/images',
        'errors' => [
            404 => '\\DogCeoSDK\\Responses\\Errors\\Breed\\ByBreed\\Images\\GetStatus404Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\DogCeoSDK\\Responses\\Errors\\Breed\\ByBreed\\Images\\GetStatus404Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breed/{breed}/images
     */
    public function get(string $breed): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['breed' => $breed]);
        return $result;
    }
}
