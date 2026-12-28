<?php
declare(strict_types=1);

namespace SdkTests;

use \DogCeoSDK\Api\Breed\ByBreed\ImagesApi;
use \DogCeoSDK\Api\Breed\ByBreed\BySubBreed\Images\RandomApi as SubBreedRandomApi;
use \DogCeoSDK\Api\Breeds\Image\RandomApi as BreedsRandomApi;
use \DogCeoSDK\Api\Breeds\ListModel\AllApi;
use \DogCeoSDK\DogCeoSDK;
use \DogCeoSDK\Path\Breed\ByBreed\BySubBreed\Images\Random as SubBreedPath;
use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Transport\Transport;
use \SDKRuntime\{ApiException, Connector};

/** Replay the recorded HTTP exchanges from contract/dog-ceo.har. */
final class RecordedAnswersTest extends TestCase
{
    /** @var list<string> */
    private array $sent = [];
    private Connector $connector;

    protected function setUp(): void
    {
        $archive = json_decode((string) file_get_contents(__DIR__ . '/../contract/dog-ceo.har'), true, 512, JSON_THROW_ON_ERROR);
        $answers = [];
        foreach ($archive['log']['entries'] as $entry) {
            $answers[$entry['request']['method'] . ' ' . $entry['request']['url']] = $entry['response'];
        }

        $transport = $this->createStub(Transport::class);
        $transport->method('send')->willReturnCallback(function (RequestInterface $request) use ($answers): Response {
            $call = $request->getMethod() . ' ' . $request->getUri();
            $this->sent[] = $call;
            self::assertArrayHasKey($call, $answers);
            $answer = $answers[$call];
            return new Response($answer['status'], ['Content-Type' => $answer['content']['mimeType']], $answer['content']['text']);
        });
        $this->connector = new Connector(DogCeoSDK::SERVERS[0]['url'], http_errors: true, transport: $transport);
    }

    public function testBreedsSubBreedsAndCounts(): void
    {
        $pictures = BreedsRandomApi::getByCount(3, $this->connector)->message;
        self::assertIsArray($pictures);
        self::assertCount(3, $pictures);
        self::assertIsArray(ImagesApi::getByBreed('hound', $this->connector)->message);

        $afghan = new SubBreedPath(['breed' => 'hound', 'subBreed' => 'afghan']);
        self::assertIsString(SubBreedRandomApi::getByBreedAndSubBreed($afghan, $this->connector)->message);
        self::assertSame('success', AllApi::get($this->connector)->status);
        self::assertSame([
            'GET https://dog.ceo/api/breeds/image/random/3',
            'GET https://dog.ceo/api/breed/hound/images',
            'GET https://dog.ceo/api/breed/hound/afghan/images/random',
            'GET https://dog.ceo/api/breeds/list/all',
        ], $this->sent);
    }

    public function testAnUnknownBreedIsAnApiException(): void
    {
        try {
            ImagesApi::getByBreed('notabreed', $this->connector);
            self::fail('a 404 is not a success');
        } catch (ApiException $error) {
            self::assertSame(404, $error->response->getStatusCode());
            self::assertSame('error', $error->error->status);
        }
    }
}
