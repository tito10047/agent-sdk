<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Mail\Dto;

/**
 * Whose header the SPF/DKIM/DMARC verdicts were read from — and so whether a sender could
 * have written them.
 *
 * Only {@see self::OurServer} is evidence: the topmost `Authentication-Results` of a mailbox
 * with no authserv-id configured may have been added by the sender, `dmarc=pass` included.
 */
enum AuthenticationSource: string
{
    /** The topmost header carrying the authserv-id configured on the mailbox. */
    case OurServer = 'nas_server';

    /** No authserv-id configured: the topmost header, whoever wrote it. */
    case TopmostHeader = 'vrchna_hlavicka';

    /** Stored before the platform read the headers at all. */
    case NotRecorded = 'pred_overenim';
}
