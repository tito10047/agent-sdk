<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Exception;

/**
 * An upload the platform will not store — type not on the whitelist, content not matching
 * its extension, too large. The message is the platform's own sentence: it names the file
 * and says what is allowed.
 */
class FileRejectedException extends \RuntimeException
{
}
