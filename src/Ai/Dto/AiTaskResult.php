<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai\Dto;

/**
 * The answer of a task, already validated against the requested schema.
 *
 * Validated means "has the shape", not "is true": what the model read still has to be checked
 * against the source by the package's own code.
 */
final readonly class AiTaskResult
{
    /**
     * @param array<string, mixed> $data      the answer, valid against the schema
     * @param int                  $runId     the recorded run that produced it (the last one, if escalated)
     * @param string               $model     the model that answered
     * @param bool                 $escalated whether the answer came only from the stronger model
     */
    public function __construct(
        public array $data,
        public int $runId,
        public string $model,
        public bool $escalated,
    ) {
    }
}
