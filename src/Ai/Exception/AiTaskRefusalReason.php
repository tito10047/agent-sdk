<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai\Exception;

/** Why the platform did not deliver an answer — so the package can tell "wait" from "fix". */
enum AiTaskRefusalReason: string
{
    /** The daily or monthly budget is spent; a person has to raise it or wait. */
    case BudgetExhausted = 'budget_exhausted';

    /** The package did not declare the task in `leoness-agent.json`. */
    case Undeclared = 'undeclared';

    /** No provider is configured (no API key) or it did not answer. */
    case ProviderUnavailable = 'provider_unavailable';

    /** Not even the stronger model produced an answer valid against the schema. */
    case InvalidOutput = 'invalid_output';
}
