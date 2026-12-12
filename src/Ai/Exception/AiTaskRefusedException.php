<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai\Exception;

/**
 * The platform did not run the task, or did not get a usable answer out of it.
 *
 * Not a crash: the processing that asked waits for a person. The message is Slovak and meant
 * to be shown; {@see self::$reason} is for code.
 */
final class AiTaskRefusedException extends \RuntimeException
{
    public function __construct(
        public readonly AiTaskRefusalReason $reason,
        string $message,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, previous: $previous);
    }
}
