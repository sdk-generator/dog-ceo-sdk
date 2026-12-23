<?php
declare(strict_types=1);

namespace DogCeoSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class BreedSubBreedPath extends UriParams
{
    #[Required]
    public string $breed;

    #[Required]
    public string $subBreed;
}
