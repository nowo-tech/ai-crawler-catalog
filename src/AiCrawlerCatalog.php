<?php

declare(strict_types=1);

namespace Nowo\AiCrawlerCatalog;

use JsonException;
use Nowo\AiCrawlerCatalog\Exception\CatalogUnreadableException;

use function file_get_contents;
use function is_array;
use function is_file;
use function is_int;
use function json_decode;

use const JSON_THROW_ON_ERROR;

/**
 * Locates and reads the data files of the catalog: `data/catalog.json` (the entries) and `schema/catalog.schema.json`
 * (its JSON Schema, draft 2020-12). The class is stateless; consumers compile the data into their own structures.
 *
 * @author Héctor Franco Aceituno <hectorfranco@nowo.tech>
 * @copyright 2026 Nowo.tech
 */
final class AiCrawlerCatalog
{
    /** Version of the data format (`schema_version` in the data file); a new major of the package changes it. */
    public const SCHEMA_VERSION = 1;

    /**
     * Absolute path of `data/catalog.json`.
     */
    public static function dataPath(): string
    {
        return __DIR__ . '/../data/catalog.json';
    }

    /**
     * Absolute path of `schema/catalog.schema.json`.
     */
    public static function schemaPath(): string
    {
        return __DIR__ . '/../schema/catalog.schema.json';
    }

    /**
     * Decodes a catalog file (by default the bundled one) and checks its schema version. It does not validate the
     * document against the JSON Schema: consumers that load data from elsewhere validate it themselves.
     *
     * @param string|null $path a catalog file; null = the bundled one
     *
     * @throws CatalogUnreadableException when the file is missing, is not a JSON object or has another schema version
     *
     * @return array<string, mixed>
     */
    public static function load(?string $path = null): array
    {
        $path ??= self::dataPath();
        $json = is_file($path) ? file_get_contents($path) : false;
        if ($json === false) {
            throw CatalogUnreadableException::missing($path);
        }

        try {
            $data = json_decode($json, true, 64, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw CatalogUnreadableException::invalidJson($path, $exception);
        }

        if (!is_array($data) || ($data['schema_version'] ?? null) !== self::SCHEMA_VERSION) {
            $version = is_array($data) && is_int($data['schema_version'] ?? null) ? $data['schema_version'] : null;

            throw CatalogUnreadableException::unsupportedVersion($path, $version);
        }

        $catalog = [];
        foreach ($data as $key => $value) {
            $catalog[(string) $key] = $value;
        }

        return $catalog;
    }
}
