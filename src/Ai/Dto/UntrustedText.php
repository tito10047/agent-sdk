<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai\Dto;

/**
 * Text the platform did not write — an e-mail of a partner, a supplier's spreadsheet — with
 * the place it came from.
 *
 * A type of its own so that nobody can hand such text to a task as if it were instructions:
 * the platform fences it ({@see \Leoness\AgentSdk\Prompt\UntrustedData::fence()}) before the
 * model sees it, every time.
 */
final readonly class UntrustedText
{
    /**
     * @param string $source where the text came from, in words a person would recognise
     */
    public function __construct(
        public string $content,
        public string $source,
    ) {
    }
}
