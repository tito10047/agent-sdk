<?php

declare(strict_types=1);

namespace Leoness\AgentSdk\Platform;

use Leoness\AgentSdk\Exception\FileRejectedException;

/**
 * How a package's own screen turns an upload into a platform file — under exactly the rules
 * every other upload of the platform goes through (whitelist, content sniffing, size), owned
 * by the person signed in.
 *
 * The result is the same handle {@see AgentFileAccessInterface} hands out, so everything that
 * reads platform files (`SourceTextInterface` for .msg and PDF, retention, the file voter)
 * treats it like any other upload. A package never writes bytes anywhere else.
 */
interface FileUploadsInterface
{
    /**
     * @param \SplFileInfo $file         the uploaded content (e.g. a request's temporary file)
     * @param string       $originalName the name the person knows the file by
     *
     * @throws FileRejectedException when the platform will not store it, with its reason
     * @throws \LogicException       when nobody is signed in
     */
    public function store(\SplFileInfo $file, string $originalName): StoredFileHandleInterface;
}
