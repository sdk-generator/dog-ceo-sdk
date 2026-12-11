<?php
declare(strict_types=1);

namespace SdkTests;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use DogCeoSDK\Configuration;
use DogCeoSDK\DogCeoSDK;

/** The SDK sends what the recorded session sent and reads what the API answered (`contract/dog-ceo.har`), with no network. */
final class RecordedAnswersTest extends TestCase
{
    /** @var list<string> */
    private static array $sent = [];

    public static function setUpBeforeClass(): void
    {
        $archive = json_decode((string) file_get_contents(__DIR__ . '/../contract/dog-ceo.har'), true, 512, JSON_THROW_ON_ERROR);
        $answers = [];
        foreach ($archive['log']['entries'] as $entry) {
            $answers[$entry['request']['method'] . ' ' . $entry['request']['url']] = $entry['response'];
        }
        $configuration = new Configuration();
        $configuration->httpClient = new class ($answers) implements ClientInterface {
            /** @param array<string, array<string, mixed>> $answers */
            public function __construct(private array $answers) {}

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                RecordedAnswersTest::record($request->getMethod() . ' ' . $request->getUri());
                $answer = $this->answers[$request->getMethod() . ' ' . $request->getUri()] ?? null;
                return $answer === null
                    ? new Response(599, [], 'not recorded')
                    : new Response($answer['status'], ['Content-Type' => $answer['content']['mimeType']], $answer['content']['text']);
            }
        };
        DogCeoSDK::configure($configuration);
    }

    public static function record(string $call): void
    {
        self::$sent[] = $call;
    }

    public function testBreedsSubBreedsAndCounts(): void
    {
        $pictures = \DogCeoSDK\Breeds\Image\Random::getByCount(3)->message;
        self::assertIsArray($pictures);
        self::assertCount(3, $pictures);
        self::assertIsArray(\DogCeoSDK\Breed\ByBreed\Images::get('hound')->message);

        $afghan = new \DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random(breed: 'hound', subBreed: 'afghan');
        self::assertIsString(\DogCeoSDK\Breed\ByBreed\BySubBreed\Images\Random::get($afghan)->message);
        self::assertSame('success', \DogCeoSDK\Breeds\ListResource\All::get()->status);
        self::assertSame([
            'GET https://dog.ceo/api/breeds/image/random/3',
            'GET https://dog.ceo/api/breed/hound/images',
            'GET https://dog.ceo/api/breed/hound/afghan/images/random',
            'GET https://dog.ceo/api/breeds/list/all',
        ], self::$sent);
    }

    public function testAnUnknownBreedIsAnApiException(): void
    {
        try {
            \DogCeoSDK\Breed\ByBreed\Images::get('notabreed');
            self::fail('a 404 is not a success');
        } catch (\SDKGenerator\Runtime\ApiException $e) {
            self::assertSame(404, $e->response->status);
        }
    }
}
