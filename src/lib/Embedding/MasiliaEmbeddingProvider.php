<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Embedding;

use Ibexa\Contracts\Core\Search\Embedding\EmbeddingProviderInterface;
use Throwable;

/**
 * The embedding provider of Ibexa's search (tag `ibexa.embedding_provider`, `provider_name: masilia_ai`), served by the provider and
 * the key of this package: the model of an `embedding_models` entry of the siteaccess configuration picks the vector size and may
 * name another model than the default one.
 *
 * @internal
 */
final readonly class MasiliaEmbeddingProvider implements EmbeddingProviderInterface
{
    /** Characters per token that a text is cut by when the caller bounds the tokens (an estimate: the models do not agree on a tokenizer). */
    private const int CHARACTERS_PER_TOKEN = 4;

    public function __construct(
        private EmbeddingSettingsResolver $resolver,
        private EmbeddingsFactory $factory,
    ) {
    }

    public function getEmbedding(string $content, ?string $model = null, ?int $maxTokens = null): array
    {
        $content = trim($content);
        if ($content === '') {
            throw new EmbeddingFailed('There is nothing to embed: the text is empty.');
        }
        if ($maxTokens !== null && $maxTokens > 0) {
            $content = mb_substr($content, 0, $maxTokens * self::CHARACTERS_PER_TOKEN);
        }

        $settings = $this->resolver->resolve();
        try {
            $vector = $this->factory->create($settings, $model)->embedText($content);
        } catch (EmbeddingFailed $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new EmbeddingFailed(sprintf('The %s embeddings call failed: %s', $settings->provider->label(), $e->getMessage()), 0, $e);
        }

        if (\count($vector) !== $settings->dimensions) {
            throw new EmbeddingFailed(sprintf('The model returned %d dimensions, %d were expected (masilia_ibexa_ai.embeddings.dimensions, and the size of the Solr field).', \count($vector), $settings->dimensions));
        }

        return array_map(floatval(...), array_values($vector));
    }
}
