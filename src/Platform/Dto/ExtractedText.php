<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Platform\Dto;

/**
 * A text the platform read out of a source (a stored file, a mail body), as numbered lines.
 *
 * Numbered rather than one string, because a package that cites what it found ("riadok 12")
 * has to cite the same number the model was shown and the person will check — the same
 * readers produce it for a task's input and for the package's own verification.
 */
final readonly class ExtractedText
{
    /**
     * @param list<SourceLine> $lines     in order, numbered from 1
     * @param string           $summary   what the source is, in one Slovak sentence
     * @param bool             $truncated whether the reader stopped before the end of the source
     */
    public function __construct(
        public array $lines,
        public string $summary = '',
        public bool $truncated = false,
    ) {
    }

    /**
     * Splits a text on line breaks (`\r\n`, `\r` or `\n`) and numbers the lines from 1.
     */
    public static function fromString(string $text, string $summary = ''): self
    {
        if ('' === $text) {
            return new self([], $summary);
        }

        $lines = [];

        foreach (preg_split('/\r\n|\r|\n/', $text) ?: [] as $index => $line) {
            $lines[] = new SourceLine($index + 1, $line);
        }

        return new self($lines, $summary);
    }

    /** Line by its number, null outside the text. */
    public function line(int $number): ?SourceLine
    {
        $line = $this->lines[$number - 1] ?? null;

        return null !== $line && $line->number === $number ? $line : null;
    }

    /** The whole text, lines joined by `\n`. */
    public function text(): string
    {
        return implode("\n", array_map(static fn (SourceLine $line): string => $line->text, $this->lines));
    }

    /** The text with a number in front of every line (`12: …`) — how a task cites it. */
    public function numbered(): string
    {
        return implode("\n", array_map(
            static fn (SourceLine $line): string => $line->number.': '.$line->text,
            $this->lines,
        ));
    }

    public function count(): int
    {
        return \count($this->lines);
    }

    public function isEmpty(): bool
    {
        return [] === $this->lines;
    }
}
