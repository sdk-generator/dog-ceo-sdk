<?php
declare(strict_types=1);

namespace DogCeoSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class BreedCountSubBreedPath extends UriParams
{
    #[Required]
    public string $breed;

    #[Required]
    public int $count;

    #[Required]
    public string $subBreed;
}
