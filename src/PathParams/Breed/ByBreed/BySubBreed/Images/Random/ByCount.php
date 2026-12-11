<?php

declare(strict_types=1);

namespace DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random;

final class ByCount extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'breed',
        'count',
        'subBreed',
    ];

    public string $breed;
    public int $count;
    public string $subBreed;

    public function __construct(string $breed, int $count, string $subBreed)
    {
        $this->breed = $breed;
        $this->count = $count;
        $this->subBreed = $subBreed;
        $this->validateLevel('request');
    }
}
