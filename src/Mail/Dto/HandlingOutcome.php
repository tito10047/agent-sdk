<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Mail\Dto;

/**
 * How a handler finished with one message — written next to the message on the platform,
 * so "why did nothing happen with this mail" has an answer on a screen, not in a log.
 *
 * A failure is not an outcome: a handler that could not do its job (a service down, a bug)
 * throws, and the platform retries the message. An outcome is a decision.
 */
final readonly class HandlingOutcome
{
    private function __construct(
        public bool $handled,
        public string $summary,
    ) {
    }

    /** The message was processed; the summary says what came of it, in one Slovak sentence. */
    public static function handled(string $summary): self
    {
        return new self(true, $summary);
    }

    /**
     * The handler looked and decided not to act — an unverified sender domain, a document
     * it does not recognise. Final: the platform will not offer the message again.
     */
    public static function refused(string $reason): self
    {
        return new self(false, $reason);
    }
}
