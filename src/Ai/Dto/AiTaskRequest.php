<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai\Dto;

use Leoness\AgentSdk\Ai\Quality;

/**
 * One narrowly bounded AI task: what to do, over which data, in which shape to answer.
 *
 * `task` is the key the package declared under `aiTasks` in `leoness-agent.json`
 * (`agent_onix.extrakcia`); the platform refuses a key nobody declared. Write it as a string
 * literal — the package vet reads the keys from the source.
 */
final readonly class AiTaskRequest
{
    /**
     * @param string               $task         declared key of the task
     * @param string               $instructions what the model is to do — the package's text, trusted
     * @param array<string, mixed> $schema       JSON Schema of the answer (an object); the answer is always validated against it
     * @param string|null          $correlation  what the run belongs to (the ID of a processing), for finding it again
     */
    public function __construct(
        public string $task,
        public string $instructions,
        public UntrustedText $input,
        public array $schema,
        public Quality $quality = Quality::Standard,
        public ?string $correlation = null,
    ) {
    }
}
