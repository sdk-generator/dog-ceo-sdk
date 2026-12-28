<?php
declare(strict_types=1);

namespace DogCeoSDK\Path\Breed\ByBreed\BySubBreed;

use \SDKRuntime\Request\UriParams;

final class Images extends UriParams
{
    public string $breed;

    public string $subBreed;
}
