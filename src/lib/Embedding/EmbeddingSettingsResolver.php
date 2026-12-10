<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Embedding;

use Masilia\Contracts\IbexaAi\Provider\ProviderConfigurationException;
use Masilia\IbexaAi\Persistence\Entity\AiProvider;
use Masilia\IbexaAi\Persistence\Repository\AiProviderRepository;
use Masilia\IbexaAi\Provider\ProviderId;
use Masilia\IbexaAi\Security\ProviderKeys;

/**
 * Reads the `embeddings` block of the configuration. The key and the URL are the ones of the block when it has them, else the ones of
 * the provider of the same kind saved in the admin (its key stays encrypted there), so one key serves the chat and the embeddings.
 *
 * @internal
 */
final readonly class EmbeddingSettingsResolver
{
    /** The providers that have an embeddings API in Neuron. */
    public const array PROVIDERS = [ProviderId::OpenAi, ProviderId::Gemini, ProviderId::Mistral, ProviderId::Ollama];

    /**
     * @param array<string, mixed> $settings the YAML `embeddings` block
     */
    public function __construct(
        private AiProviderRepository $providers,
        private ProviderKeys $keys,
        private array $settings,
    ) {
    }

    public function isConfigured(): bool
    {
        return \is_string($this->settings['provider'] ?? null) && $this->settings['provider'] !== '';
    }

    /**
     * @throws EmbeddingFailed when the block is empty, names a provider without embeddings, or the stored key cannot be read
     */
    public function resolve(): EmbeddingSettings
    {
        if (!$this->isConfigured()) {
            throw new EmbeddingFailed('No provider is configured for the embeddings (masilia_ibexa_ai.embeddings.provider).');
        }

        $provider = ProviderId::tryFrom((string) $this->settings['provider']);
        if ($provider === null || !\in_array($provider, self::PROVIDERS, true)) {
            throw new EmbeddingFailed(sprintf('The provider "%s" has no embeddings: use one of %s.', (string) $this->settings['provider'], implode(', ', array_map(static fn (ProviderId $p): string => $p->value, self::PROVIDERS))));
        }

        $key = $this->text('api_key');
        $url = $this->text('api_url');
        if ($key === null || $url === null) {
            $stored = $this->providers->findOneBy(['identifier' => $provider->value]);
            if ($stored instanceof AiProvider) {
                try {
                    $key ??= $this->keys->reveal($stored);
                } catch (ProviderConfigurationException $e) {
                    throw new EmbeddingFailed($e->getMessage(), 0, $e);
                }
                $url ??= $stored->getApiUrl();
            }
        }
        if ($provider->requiresApiKey() && $key === null) {
            throw new EmbeddingFailed(sprintf('No API key for the %s embeddings: set masilia_ibexa_ai.embeddings.api_key or save the provider in the admin.', $provider->label()));
        }

        return new EmbeddingSettings($provider, (string) ($this->settings['model'] ?? ''), (int) ($this->settings['dimensions'] ?? 1536), $key, $url);
    }

    private function text(string $name): ?string
    {
        $value = $this->settings[$name] ?? null;

        return \is_string($value) && $value !== '' ? $value : null;
    }
}
