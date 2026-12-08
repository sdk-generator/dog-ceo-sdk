<?php

declare(strict_types=1);

namespace DogCeoSDK\Resources\Breed\ByBreed\BySubBreed;

final class Images extends \DogCeoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/breed/{breed}/{subBreed}/images',
        'responseType' => '\\DogCeoSDK\\DTOs\\Random',
    ];

    /**
     * GET /breed/{breed}/{subBreed}/images
     */
    public function get(\DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images $identifier): \DogCeoSDK\DTOs\Random
    {
        /** @var \DogCeoSDK\DTOs\Random $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier);
        return $result;
    }
}
