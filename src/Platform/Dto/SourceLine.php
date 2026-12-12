<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Platform\Dto;

/**
 * One line of a source file with its number — the number a citation points back to.
 */
final readonly class SourceLine
{
    /**
     * @param int         $number   one-based, as a person counts lines
     * @param string|null $location where in the file, in words ("hárok Ceny, riadok 12", "strana 3"), when the reader knows
     */
    public function __construct(
        public int $number,
        public string $text,
        public ?string $location = null,
    ) {
    }
}
