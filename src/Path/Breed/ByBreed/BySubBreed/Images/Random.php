<?php
declare(strict_types=1);

namespace DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images;

use \SDKRuntime\Request\UriParams;

final class Random extends UriParams
{
    public string $breed;

    public string $subBreed;
}
