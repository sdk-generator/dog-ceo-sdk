<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use DogCeoSDK\Breed\ByBreed\BySubBreed\Images\Random as SubBreedRandom;
use DogCeoSDK\Breed\ByBreed\Images;
use DogCeoSDK\Breeds\Image\Random;
use DogCeoSDK\Configuration;
use DogCeoSDK\DogCeoSDK;
use DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random as SubBreed;

DogCeoSDK::configure(new Configuration());

echo json_encode(Random::getByCount(3)->message), "\n";       // three random pictures
echo json_encode(Images::get('hound')->message), "\n";        // every hound picture

$afghan = new SubBreed(breed: 'hound', subBreed: 'afghan');
echo json_encode(SubBreedRandom::get($afghan)->message), "\n";  // one Afghan hound
