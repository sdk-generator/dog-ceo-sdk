<?php
declare(strict_types=1);

namespace DogCeoSDK\DTOs\Breed\ByBreed\Images\Get;

use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public int $code;

    public string $message;

    public string $status;
}
