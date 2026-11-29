<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Os\Neuron;

use Masilia\Contracts\IbexaAi\Os\Capability;
use Masilia\IbexaAi\Os\Access\CapabilityAccess;
use Masilia\IbexaAi\Os\CapabilityRegistry;
use Masilia\IbexaAi\Os\Execution\CapabilityRunner;

/**
 * The capabilities the current user may use, as Neuron tools.
 *
 * @internal
 */
readonly class CapabilityToolPool
{
    public function __construct(
        private CapabilityRegistry $registry,
        private CapabilityAccess $access,
        private CapabilityRunner $runner,
    ) {
    }

    /**
     * @return list<CapabilityTool>
     */
    public function forCurrentUser(): array
    {
        return array_values(array_map(
            fn (Capability $capability): CapabilityTool => new CapabilityTool($capability, $this->runner),
            array_filter($this->registry->all(), $this->access->allowed(...)),
        ));
    }
}
