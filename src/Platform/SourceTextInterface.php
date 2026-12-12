<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Platform;

use Leoness\AgentSdk\Exception\FileUnreadableException;
use Leoness\AgentSdk\Platform\Dto\ExtractedText;

/**
 * The platform's readers (msg, pdf, docx, xlsx, csv) for a package: a file as numbered lines.
 *
 * A package then writes no OLE or PDF parser of its own, and checking a citation works over
 * the same text a task was given.
 */
interface SourceTextInterface
{
    /**
     * @param StoredFileHandleInterface $file a handle the platform issued ({@see AgentFileAccessInterface})
     *
     * @throws FileUnreadableException when no reader handles the format or the file cannot be read
     */
    public function text(StoredFileHandleInterface $file): ExtractedText;
}
