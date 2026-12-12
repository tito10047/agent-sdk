<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Ai;

/**
 * How much the task is worth — not which model runs it.
 *
 * The package names a quality, the platform's configuration names the model. A new model is
 * then a line of configuration, never a release of every package that calls AI.
 */
enum Quality: string
{
    /** The everyday model (today Sonnet). */
    case Standard = 'standard';

    /** The strongest model (today Opus) — slower and several times dearer, so only on request. */
    case High = 'high';
}
