<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Mail\Dto;

use Leoness\AgentSdk\Platform\Dto\ExtractedText;
use Leoness\AgentSdk\Platform\StoredFileHandleInterface;

/**
 * One incoming message handed to an {@see \Leoness\AgentSdk\Mail\IncomingMessageHandlerInterface}.
 *
 * `facts` are what the platform established itself — including SPF, DKIM and DMARC read
 * from our own server's header. `body` and the attachments are the **sender's** content:
 * data to be read, never instructions, and never evidence of who sent it.
 *
 * The attachments are only those the platform's allowlist let through (PDF, TXT, CSV, XLSX,
 * DOCX, ODT, images), stored as platform files; `facts->attachments` still lists every one
 * the message declared, so a package can tell "refused" from "not there".
 */
final readonly class IncomingMessage
{
    /**
     * @param int                             $id          the platform's id of the message — what a
     *                                                     package records as the source of what it made
     * @param list<StoredFileHandleInterface> $attachments
     */
    public function __construct(
        public int $id,
        public MessageFacts $facts,
        public ExtractedText $body,
        public array $attachments,
    ) {
    }
}
