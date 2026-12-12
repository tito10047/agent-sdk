<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Mail;

use Leoness\AgentSdk\Mail\Dto\HandlingOutcome;
use Leoness\AgentSdk\Mail\Dto\IncomingMessage;
use Leoness\AgentSdk\Mail\Dto\MessageFacts;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * A package's automatic processing of incoming mail — what runs after a mailbox sync, with
 * no person and no model in between.
 *
 * The platform calls it only for mailboxes an administrator assigned this handler to, only
 * for incoming messages synced after the assignment, and at most once per (message, handler):
 * a repeated sync never offers the same message again. {@see handle()} runs in the queue
 * worker; an exception is retried (three times, then the failed queue) and recorded.
 *
 * **The platform decides nothing about the sender.** It hands over SPF, DKIM and DMARC in
 * `MessageFacts::$authentication` and the domain in `MessageFacts::fromDomain()`; whether
 * that is a partner is the package's business. A handler that acts on a document MUST refuse
 * ({@see HandlingOutcome::refused()}) a message whose DMARC is not `pass` or whose domain is
 * not one it was configured to trust — the From header alone is the sender's text, and
 * anyone can write it.
 *
 * Implementations are tagged automatically; {@see key()} must be unique across packages.
 */
#[AutoconfigureTag(self::TAG)]
interface IncomingMessageHandlerInterface
{
    public const string TAG = 'leoness.incoming_message_handler';

    /**
     * snake_case, e.g. `onix_potvrdenie_dodavatela` — what the administrator assigns to a
     * mailbox and what the record of every handling carries. A literal: it is read when the
     * container is built, before any constructor runs.
     */
    public function key(): string;

    /**
     * Whether the message is one for this handler at all — asked at sync time, from the
     * facts only, so it must be cheap and must not throw. `false` is final for the message.
     */
    public function wants(MessageFacts $message): bool;

    /**
     * @throws \Throwable when processing failed and is worth retrying
     */
    public function handle(IncomingMessage $message): HandlingOutcome;
}
