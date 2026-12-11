<?php

declare(strict_types=1);

namespace DogCeoSDK\PathParams\Breed\ByBreed\Images\Random;

final class ByCount extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'breed',
        'count',
    ];

    public string $breed;
    public int $count;

    public function __construct(string $breed, int $count)
    {
        $this->breed = $breed;
        $this->count = $count;
        $this->validateLevel('request');
    }
}
