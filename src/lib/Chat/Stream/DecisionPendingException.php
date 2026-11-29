<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Chat\Stream;

use RuntimeException;

/**
 * A new message arrived while a change still waits for its decision: the run is suspended and takes no message.
 *
 * @internal
 */
final class DecisionPendingException extends RuntimeException
{
}
