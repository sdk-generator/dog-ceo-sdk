# Dog CEO SDK for PHP: operations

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
