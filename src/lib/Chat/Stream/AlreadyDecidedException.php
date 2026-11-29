<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Chat\Stream;

use RuntimeException;

/**
 * A decision arrived for a change that is no longer waiting: it was decided already, typically in another window.
 *
 * @internal
 */
final class AlreadyDecidedException extends RuntimeException
{
}
