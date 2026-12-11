<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Tests\Lib\Embedding;

use Masilia\IbexaAi\Embedding\EmbeddingFailed;
use Masilia\IbexaAi\Embedding\EmbeddingSettings;
use Masilia\IbexaAi\Embedding\EmbeddingSettingsResolver;
use Masilia\IbexaAi\Embedding\EmbeddingsFactory;
use Masilia\IbexaAi\Embedding\MasiliaEmbeddingProvider;
use Masilia\IbexaAi\Persistence\Entity\AiProvider;
use Masilia\IbexaAi\Persistence\Repository\AiProviderRepository;
use Masilia\IbexaAi\Provider\ProviderId;
use Masilia\IbexaAi\Security\ProviderKeys;
use Masilia\IbexaAi\Security\SecretCipher;
use NeuronAI\RAG\Embeddings\EmbeddingsProviderInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(MasiliaEmbeddingProvider::class)]
#[CoversClass(EmbeddingSettingsResolver::class)]
#[CoversClass(EmbeddingsFactory::class)]
final class MasiliaEmbeddingProviderTest extends TestCase
{
    /** @param array<string, mixed> $settings */
    private function resolver(array $settings, ?AiProvider $stored = null): EmbeddingSettingsResolver
    {
        $repository = $this->createStub(AiProviderRepository::class);
        $repository->method('findOneBy')->willReturn($stored);

        return new EmbeddingSettingsResolver($repository, new ProviderKeys(SecretCipher::fromConfiguration(null, 'test-secret')), $settings);
    }

    private function provider(EmbeddingSettingsResolver $resolver, EmbeddingsProviderInterface $neuron, ?string &$modelUsed = null): MasiliaEmbeddingProvider
    {
        $factory = $this->createStub(EmbeddingsFactory::class);
        $factory->method('create')->willReturnCallback(static function (EmbeddingSettings $s, ?string $model) use ($neuron, &$modelUsed): EmbeddingsProviderInterface {
            $modelUsed = $model;

            return $neuron;
        });

        return new MasiliaEmbeddingProvider($resolver, $factory);
    }

    private function neuron(int $size): EmbeddingsProviderInterface
    {
        $neuron = $this->createStub(EmbeddingsProviderInterface::class);
        $neuron->method('embedText')->willReturn(array_fill(0, $size, 1));

        return $neuron;
    }

    private const array OPENAI = ['provider' => 'openai', 'model' => 'text-embedding-3-small', 'dimensions' => 4, 'api_key' => 'k'];

    public function testAVectorOfTheAnnouncedSizeIsReturnedAsFloats(): void
    {
        $vector = $this->provider($this->resolver(self::OPENAI), $this->neuron(4))->getEmbedding('hello');

        self::assertSame([1.0, 1.0, 1.0, 1.0], $vector);
    }

    public function testAVectorOfAnotherSizeIsRefused(): void
    {
        $this->expectException(EmbeddingFailed::class);
        $this->expectExceptionMessage('3 dimensions, 4 were expected');
        $this->provider($this->resolver(self::OPENAI), $this->neuron(3))->getEmbedding('hello');
    }

    public function testAnEmptyTextIsRefusedBeforeAnyCall(): void
    {
        $this->expectException(EmbeddingFailed::class);
        $this->provider($this->resolver([]), $this->neuron(4))->getEmbedding("  \n");
    }

    public function testTheModelOfTheCallerIsPassedOn(): void
    {
        $used = null;
        $this->provider($this->resolver(self::OPENAI), $this->neuron(4), $used)->getEmbedding('hello', 'text-embedding-3-large');

        self::assertSame('text-embedding-3-large', $used);
    }

    public function testTheTextIsCutToTheTokensAsked(): void
    {
        $seen = null;
        $neuron = $this->createStub(EmbeddingsProviderInterface::class);
        $neuron->method('embedText')->willReturnCallback(static function (string $text) use (&$seen): array {
            $seen = $text;

            return [0, 0, 0, 0];
        });

        $this->provider($this->resolver(self::OPENAI), $neuron)->getEmbedding(str_repeat('a', 100), null, 5);

        self::assertSame(20, \strlen((string) $seen));
    }

    public function testAFailureOfTheCallBecomesAnIbexaEmbeddingException(): void
    {
        $neuron = $this->createStub(EmbeddingsProviderInterface::class);
        $neuron->method('embedText')->willThrowException(new RuntimeException('HTTP 401'));

        $this->expectException(EmbeddingFailed::class);
        $this->expectExceptionMessage('HTTP 401');
        $this->provider($this->resolver(self::OPENAI), $neuron)->getEmbedding('hello');
    }

    public function testWithoutAProviderNothingIsCalled(): void
    {
        self::assertFalse($this->resolver([])->isConfigured());
        $this->expectException(EmbeddingFailed::class);
        $this->resolver([])->resolve();
    }

    public function testAProviderWithoutEmbeddingsIsRefused(): void
    {
        $this->expectException(EmbeddingFailed::class);
        $this->resolver(['provider' => 'anthropic', 'model' => 'x'])->resolve();
    }

    public function testTheKeyOfTheAdminProviderServesWhenTheBlockHasNone(): void
    {
        $stored = new AiProvider();
        $stored->setIdentifier('openai');
        $stored->setApiKey('admin-key');

        $settings = $this->resolver(['provider' => 'openai', 'model' => 'm', 'dimensions' => 8], $stored)->resolve();

        self::assertSame('admin-key', $settings->apiKey);
        self::assertSame(8, $settings->dimensions);
        self::assertSame(ProviderId::OpenAi, $settings->provider);
    }

    public function testAProviderThatNeedsAKeyWithoutOneIsRefused(): void
    {
        $this->expectException(EmbeddingFailed::class);
        $this->resolver(['provider' => 'openai', 'model' => 'm'])->resolve();
    }

    public function testOllamaNeedsNoKey(): void
    {
        $settings = $this->resolver(['provider' => 'ollama', 'model' => 'nomic-embed-text', 'dimensions' => 768])->resolve();

        self::assertNull($settings->apiKey);
    }

    public function testTheFactoryBuildsTheNeuronProviderOfTheSameKind(): void
    {
        $factory = new EmbeddingsFactory();
        foreach (['openai', 'mistral', 'gemini', 'ollama'] as $id) {
            $settings = new EmbeddingSettings(ProviderId::from($id), 'm', 8, 'k', null);
            self::assertInstanceOf(EmbeddingsProviderInterface::class, $factory->create($settings), $id);
        }
        $this->expectException(EmbeddingFailed::class);
        $factory->create(new EmbeddingSettings(ProviderId::Anthropic, 'm', 8, 'k'));
    }
}
