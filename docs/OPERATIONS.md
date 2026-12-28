# Dog CEO SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Random`](../src/DTOs/Random.php) in this SDK.

```php
use \DogCeoSDK\DTOs\Random;
```

## Runtime 4 preview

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

## Runtime 3 operations for 0.4.0

11 operations. Each is a static method of a facade class (`DogCeoSDK\...`); configure the SDK once with `DogCeoSDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| GET /breed/{breed}/images | GET | `/breed/{breed}/images` | `Breed\ByBreed\Images::get($breed)` |
| GET /breed/{breed}/images/random | GET | `/breed/{breed}/images/random` | `Breed\ByBreed\Images\Random::get($breed)` |
| GET /breed/{breed}/images/random/{count} | GET | `/breed/{breed}/images/random/{count}` | `Breed\ByBreed\Images\Random::getByCount($path)` |
| GET /breed/{breed}/list | GET | `/breed/{breed}/list` | `Breed\ByBreed\ListResource::get($breed)` |
| GET /breed/{breed}/{subBreed}/images | GET | `/breed/{breed}/{subBreed}/images` | `Breed\ByBreed\BySubBreed\Images::get($path)` |
| GET /breed/{breed}/{subBreed}/images/random | GET | `/breed/{breed}/{subBreed}/images/random` | `Breed\ByBreed\BySubBreed\Images\Random::get($path)` |
| GET /breed/{breed}/{subBreed}/images/random/{count} | GET | `/breed/{breed}/{subBreed}/images/random/{count}` | `Breed\ByBreed\BySubBreed\Images\Random::getByCount($path)` |
| GET /breeds/image/random | GET | `/breeds/image/random` | `Breeds\Image\Random::get()` |
| GET /breeds/image/random/{count} | GET | `/breeds/image/random/{count}` | `Breeds\Image\Random::getByCount($count)` |
| GET /breeds/list | GET | `/breeds/list` | `Breeds\ListResource::get()` |
| GET /breeds/list/all | GET | `/breeds/list/all` | `Breeds\ListResource\All::get()` |

For rows with `$path`, use the class in the `DogCeoSDK\PathParams\` namespace and supply the values shown below.

| Route | Path class relative to the namespace | Required constructor arguments |
| --- | --- | --- |
| `/breed/{breed}/images/random/{count}` | `Breed\ByBreed\Images\Random\ByCount` | `string $breed, int $count` |
| `/breed/{breed}/{subBreed}/images` | `Breed\ByBreed\BySubBreed\Images` | `string $breed, string $subBreed` |
| `/breed/{breed}/{subBreed}/images/random` | `Breed\ByBreed\BySubBreed\Images\Random` | `string $breed, string $subBreed` |
| `/breed/{breed}/{subBreed}/images/random/{count}` | `Breed\ByBreed\BySubBreed\Images\Random\ByCount` | `string $breed, int $count, string $subBreed` |

The [quick start](../README.md#quick-start) shows a call with a sub-breed.
