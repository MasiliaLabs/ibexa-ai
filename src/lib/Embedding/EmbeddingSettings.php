<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Embedding;

use Masilia\IbexaAi\Provider\ProviderId;

/**
 * How to reach the model that turns a text into a vector.
 *
 * @internal
 */
final readonly class EmbeddingSettings
{
    public function __construct(
        public ProviderId $provider,
        public string $model,
        /** The size of the vectors: the dimensions of the model, which the Solr field of the same size must have. */
        public int $dimensions,
        public ?string $apiKey = null,
        public ?string $apiUrl = null,
    ) {
        if ($model === '') {
            throw new EmbeddingFailed('A model identifier is required for the embeddings.');
        }
        if ($dimensions < 1) {
            throw new EmbeddingFailed('The dimensions of the embeddings must be at least 1.');
        }
    }
}
