<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Chat\Stream;

use Generator;
use JsonException;
use NeuronAI\Workflow\Streaming\ProtocolEvent;
use NeuronAI\Workflow\Streaming\SSEEncoder;

/**
 * Server-Sent Events framing of an AG-UI run: Neuron's own encoder, plus the keep-alive comment (a line starting
 * with a colon, which clients ignore and proxies count as activity).
 *
 * @internal
 */
final class AgUiFrames
{
    public const string KEEP_ALIVE_FRAME = ": keep-alive\n\n";

    /**
     * @param Generator<int, object, mixed, mixed> $events the events of the run: protocol events, as the adapter of the run makes them
     *
     * @return Generator<int, string>
     */
    public static function encode(Generator $events): Generator
    {
        while ($events->valid()) {
            $event = $events->current();

            if (!$event instanceof ProtocolEvent) {
                // A native chunk that the adapter did not translate: nothing to put on the wire.
                $events->next();
                continue;
            }

            if ($event->type === ReasoningFilteredAGUIAdapter::KEEP_ALIVE) {
                yield self::KEEP_ALIVE_FRAME;
                $events->next();
                continue;
            }

            try {
                $frame = SSEEncoder::frame($event);
            } catch (JsonException $e) {
                // The wire cannot carry this event: raised inside the run, the adapter can close the protocol.
                $events->throw($e);
                continue;
            }

            yield $frame;
            $events->next();
        }
    }
}
