<?php
declare(strict_types=1);

namespace DogCeoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Random extends DTO
{
    public mixed $message;

    public string $status;
}
