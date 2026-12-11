<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Embedding;

use Ibexa\Contracts\Core\Search\Embedding\EmbeddingProviderExceptionInterface;
use RuntimeException;

/**
 * The embedding of a text could not be obtained (no provider configured, the call failed, the vector is not of the size announced).
 *
 * @internal
 */
final class EmbeddingFailed extends RuntimeException implements EmbeddingProviderExceptionInterface
{
}
