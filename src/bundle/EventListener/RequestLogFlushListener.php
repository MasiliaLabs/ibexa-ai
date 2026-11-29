<?php

declare(strict_types=1);

namespace Masilia\Bundle\IbexaAi\EventListener;

use Masilia\IbexaAi\Observability\DoctrineRequestLogger;
use Symfony\Component\Console\Event\ConsoleTerminateEvent;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\TerminateEvent;

/** @internal */
final readonly class RequestLogFlushListener
{
    public function __construct(
        private DoctrineRequestLogger $logger,
    ) {
    }

    public function onTerminate(TerminateEvent|ConsoleTerminateEvent|ExceptionEvent $event): void
    {
        $this->logger->flush();
    }
}
