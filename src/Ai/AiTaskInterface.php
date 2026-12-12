<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai;

use Leoness\AgentSdk\Ai\Dto\AiTaskRequest;
use Leoness\AgentSdk\Ai\Dto\AiTaskResult;
use Leoness\AgentSdk\Ai\Exception\AiTaskRefusedException;

/**
 * The only way a package reaches an AI model.
 *
 * One call with a structured answer — no tools, no loop. The platform owns everything around
 * it: which model a quality means, the budget, the record of every run (agent, version, user,
 * input, tokens, price), the fence around untrusted input and the validation of the answer.
 * A package never talks to a provider itself.
 */
interface AiTaskInterface
{
    /**
     * @throws AiTaskRefusedException budget exhausted, task undeclared, provider unavailable
     *                                or no valid answer even after escalation
     */
    public function run(AiTaskRequest $request): AiTaskResult;
}
