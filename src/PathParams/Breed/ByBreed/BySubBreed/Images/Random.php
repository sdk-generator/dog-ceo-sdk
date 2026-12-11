<?php

declare(strict_types=1);

namespace DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images;

final class Random extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'breed',
        'subBreed',
    ];

    public string $breed;
    public string $subBreed;

    public function __construct(string $breed, string $subBreed)
    {
        $this->breed = $breed;
        $this->subBreed = $subBreed;
        $this->validateLevel('request');
    }
}
