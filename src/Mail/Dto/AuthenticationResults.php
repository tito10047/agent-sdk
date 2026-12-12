<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Mail\Dto;

/**
 * SPF, DKIM and DMARC of one message, and {@see self::$source} — whose header they were read
 * from. Only a verdict from our own receiving server ({@see isFromOurServer()}) is one a
 * sender cannot forge by writing a header of the same name; anything acting on a verdict
 * without a person in between must check it.
 */
final readonly class AuthenticationResults
{
    public function __construct(
        public AuthVerdict $spf = AuthVerdict::Unknown,
        public AuthVerdict $dkim = AuthVerdict::Unknown,
        public AuthVerdict $dmarc = AuthVerdict::Unknown,
        public AuthenticationSource $source = AuthenticationSource::NotRecorded,
    ) {
    }

    public function isFromOurServer(): bool
    {
        return AuthenticationSource::OurServer === $this->source;
    }

    public function anyFailed(): bool
    {
        return $this->spf->failed() || $this->dkim->failed() || $this->dmarc->failed();
    }
}
