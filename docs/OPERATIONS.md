# Dog CEO SDK for PHP: operations

[All 11 operations](#operation-index) are available under `DogCeoSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Random`](../src/DTOs/Random.php) in this SDK.

```php
use \DogCeoSDK\DTOs\Random;
```

## Operation example

For a random photo, pass the breed and sub-breed together in a typed path. Single path parameters still accept a scalar, as in `\DogCeoSDK\Api\Breed\ByBreed\ImagesApi::getByBreed('hound', $connector)`.

```php
use \DogCeoSDK\Api\Breed\ByBreed\BySubBreed\Images\RandomApi as SubBreedRandomApi;
use \DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images\Random as SubBreedPath;
use \SDKRuntime\Connector;

$connector = new Connector(SubBreedRandomApi::SERVERS[0]['url'], http_errors: true);
$path = new SubBreedPath(['breed' => 'hound', 'subBreed' => 'afghan']);
$photoUrl = SubBreedRandomApi::getByBreedAndSubBreed($path, $connector)->message;
```

See the [generated API classes](../src/Api) and [offline tests](../Tests/RecordedAnswersTest.php).

## Operation index

| Operation | HTTP | Path | Method under `DogCeoSDK\Api` |
| --- | --- | --- | --- |
| GET /breed/{breed}/images | GET | `/breed/{breed}/images` | [`Breed\ByBreed\ImagesApi::getByBreed()`](../src/Api/Breed/ByBreed/ImagesApi.php#L16) |
| GET /breed/{breed}/images/random | GET | `/breed/{breed}/images/random` | [`Breed\ByBreed\Images\RandomApi::getByBreed()`](../src/Api/Breed/ByBreed/Images/RandomApi.php#L16) |
| GET /breed/{breed}/images/random/{count} | GET | `/breed/{breed}/images/random/{count}` | [`Breed\ByBreed\Images\RandomApi::getByBreedAndCount()`](../src/Api/Breed/ByBreed/Images/RandomApi.php#L30) |
| GET /breed/{breed}/list | GET | `/breed/{breed}/list` | [`Breed\ByBreed\ListModelApi::getByBreed()`](../src/Api/Breed/ByBreed/ListModelApi.php#L15) |
| GET /breed/{breed}/{subBreed}/images | GET | `/breed/{breed}/{subBreed}/images` | [`Breed\ByBreed\BySubBreed\ImagesApi::getByBreedAndSubBreed()`](../src/Api/Breed/ByBreed/BySubBreed/ImagesApi.php#L15) |
| GET /breed/{breed}/{subBreed}/images/random | GET | `/breed/{breed}/{subBreed}/images/random` | [`Breed\ByBreed\BySubBreed\Images\RandomApi::getByBreedAndSubBreed()`](../src/Api/Breed/ByBreed/BySubBreed/Images/RandomApi.php#L16) |
| GET /breed/{breed}/{subBreed}/images/random/{count} | GET | `/breed/{breed}/{subBreed}/images/random/{count}` | [`Breed\ByBreed\BySubBreed\Images\RandomApi::getByBreedAndSubBreedAndCount()`](../src/Api/Breed/ByBreed/BySubBreed/Images/RandomApi.php#L30) |
| GET /breeds/image/random | GET | `/breeds/image/random` | [`Breeds\Image\RandomApi::get()`](../src/Api/Breeds/Image/RandomApi.php#L15) |
| GET /breeds/image/random/{count} | GET | `/breeds/image/random/{count}` | [`Breeds\Image\RandomApi::getByCount()`](../src/Api/Breeds/Image/RandomApi.php#L27) |
| GET /breeds/list | GET | `/breeds/list` | [`Breeds\ListModelApi::get()`](../src/Api/Breeds/ListModelApi.php#L14) |
| GET /breeds/list/all | GET | `/breeds/list/all` | [`Breeds\ListModel\AllApi::get()`](../src/Api/Breeds/ListModel/AllApi.php#L14) |
