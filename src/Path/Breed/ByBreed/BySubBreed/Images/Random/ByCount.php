<?php
declare(strict_types=1);

namespace DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images\Random;

use \SDKRuntime\Request\UriParams;

final class ByCount extends UriParams
{
    public string $breed;

    public int $count;

    public string $subBreed;
}
