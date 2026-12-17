<?php

declare(strict_types=1);

namespace Nowo\AiCrawlerCatalog\Exception;

use JsonException;
use RuntimeException;

use function sprintf;

/**
 * A catalog file cannot be used: missing, not JSON, or written for another schema version.
 */
final class CatalogUnreadableException extends RuntimeException
{
    /**
     * The file does not exist or cannot be read.
     */
    public static function missing(string $path): self
    {
        return new self(sprintf('The AI crawler catalog file "%s" cannot be read.', $path));
    }

    /**
     * The file is not valid JSON.
     */
    public static function invalidJson(string $path, JsonException $previous): self
    {
        return new self(sprintf('The AI crawler catalog file "%s" is not valid JSON.', $path), 0, $previous);
    }

    /**
     * The file is not an object with the supported `schema_version`.
     */
    public static function unsupportedVersion(string $path, ?int $version): self
    {
        return new self(sprintf('The AI crawler catalog file "%s" has schema version %s; this package reads version 1.', $path, $version === null ? 'none' : (string) $version));
    }
}
