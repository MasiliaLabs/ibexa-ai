<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Embedding;

use Masilia\IbexaAi\Provider\ProviderFactory;
use Masilia\IbexaAi\Provider\ProviderId;
use NeuronAI\RAG\Embeddings\EmbeddingsProviderInterface;
use NeuronAI\RAG\Embeddings\GeminiEmbeddingsProvider;
use NeuronAI\RAG\Embeddings\MistralEmbeddingsProvider;
use NeuronAI\RAG\Embeddings\OllamaEmbeddingsProvider;
use NeuronAI\RAG\Embeddings\OpenAIEmbeddingsProvider;
use NeuronAI\RAG\Embeddings\OpenAILikeEmbeddings;

/**
 * Turns the settings into the Neuron embeddings provider of the same kind.
 *
 * @internal
 */
class EmbeddingsFactory
{
    public function create(EmbeddingSettings $settings, ?string $model = null): EmbeddingsProviderInterface
    {
        $model = $model !== null && $model !== '' ? $model : $settings->model;
        $key = $settings->apiKey ?? '';

        return match ($settings->provider) {
            ProviderId::OpenAi => $settings->apiUrl === null
                ? new OpenAIEmbeddingsProvider($key, $model, $settings->dimensions)
                : new OpenAILikeEmbeddings(ProviderFactory::normalizeBaseUri($settings->apiUrl), $key, $model, $settings->dimensions),
            ProviderId::Mistral => new MistralEmbeddingsProvider($key, $model, $settings->dimensions),
            ProviderId::Gemini => new GeminiEmbeddingsProvider($key, $model, ['outputDimensionality' => $settings->dimensions]),
            ProviderId::Ollama => new OllamaEmbeddingsProvider(
                $model,
                $settings->apiUrl !== null ? rtrim($settings->apiUrl, '/').(str_ends_with(rtrim($settings->apiUrl, '/'), '/api') ? '' : '/api') : 'http://localhost:11434/api',
            ),
            default => throw new EmbeddingFailed(sprintf('The provider "%s" has no embeddings.', $settings->provider->value)),
        };
    }
}
