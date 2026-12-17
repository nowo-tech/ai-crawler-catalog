<?php

declare(strict_types=1);

namespace Nowo\AiCrawlerCatalog\Tests\Unit;

use Nowo\AiCrawlerCatalog\AiCrawlerCatalog;
use Opis\JsonSchema\Errors\ErrorFormatter;
use Opis\JsonSchema\Errors\ValidationError;
use Opis\JsonSchema\Validator;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

use function array_count_values;
use function array_filter;
use function array_is_list;
use function array_map;
use function file_get_contents;
use function in_array;
use function is_array;
use function json_decode;
use function json_encode;
use function str_starts_with;
use function strtolower;

use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

/**
 * The shipped data: valid against the schema, and consistent beyond what a JSON Schema can say.
 *
 * @phpstan-type Entry array{id: string, operator: string, ua_tokens: list<string>, robots_tokens: list<string>, control_token: bool, verification: array<mixed>, source: array<mixed>, to_confirm: list<string>}
 */
#[CoversNothing]
final class CatalogDataTest extends TestCase
{
    public function testTheDataMatchesTheSchema(): void
    {
        $validator = new Validator();
        $validator->resolver()?->registerFile('https://github.com/nowo-tech/ai-crawler-catalog/blob/main/schema/catalog.schema.json', AiCrawlerCatalog::schemaPath());
        $data   = json_decode((string) file_get_contents(AiCrawlerCatalog::dataPath()), false, 64, JSON_THROW_ON_ERROR);
        $result = $validator->validate($data, 'https://github.com/nowo-tech/ai-crawler-catalog/blob/main/schema/catalog.schema.json');

        $errors = $result->error() instanceof ValidationError ? (new ErrorFormatter())->format($result->error()) : [];
        self::assertTrue($result->isValid(), (string) json_encode($errors, JSON_PRETTY_PRINT));
    }

    public function testTheSchemaRefusesAnUnknownField(): void
    {
        $validator = new Validator();
        $validator->resolver()?->registerFile('https://github.com/nowo-tech/ai-crawler-catalog/blob/main/schema/catalog.schema.json', AiCrawlerCatalog::schemaPath());
        $data = json_decode((string) file_get_contents(AiCrawlerCatalog::dataPath()), false, 64, JSON_THROW_ON_ERROR);
        self::assertInstanceOf(stdClass::class, $data);
        $data->unknown = true;

        self::assertFalse($validator->validate($data, 'https://github.com/nowo-tech/ai-crawler-catalog/blob/main/schema/catalog.schema.json')->isValid());
    }

    public function testTheSchemaRefusesIpLiteralAndSingleLabelUrls(): void
    {
        foreach (['https://127.0.0.1/ranges.json', 'https://localhost/ranges.json', 'https://[::1]/x', 'https://Example.COM/x', 'https://a@example.com/x', 'https://example.com:8443/x'] as $url) {
            $validator = new Validator();
            $validator->resolver()?->registerFile('https://github.com/nowo-tech/ai-crawler-catalog/blob/main/schema/catalog.schema.json', AiCrawlerCatalog::schemaPath());
            $data = json_decode((string) file_get_contents(AiCrawlerCatalog::dataPath()), false, 64, JSON_THROW_ON_ERROR);
            self::assertInstanceOf(stdClass::class, $data);
            self::assertIsArray($data->operators);
            self::assertInstanceOf(stdClass::class, $data->operators[0]);
            $data->operators[0]->website = $url;

            self::assertFalse($validator->validate($data, 'https://github.com/nowo-tech/ai-crawler-catalog/blob/main/schema/catalog.schema.json')->isValid(), $url);
        }
    }

    public function testIdsAndOperatorsAreUniqueAndReferenced(): void
    {
        $operators = [];
        foreach (self::list(AiCrawlerCatalog::load()['operators']) as $operator) {
            self::assertIsArray($operator);
            self::assertIsString($operator['id']);
            $operators[] = $operator['id'];
        }
        $ids = array_map(static fn (array $entry): string => $entry['id'], self::entries());

        self::assertSame([], array_filter(array_count_values($operators), static fn (int $n): bool => $n > 1), 'duplicate operator id');
        self::assertSame([], array_filter(array_count_values($ids), static fn (int $n): bool => $n > 1), 'duplicate entry id');
        foreach (self::entries() as $entry) {
            self::assertContains($entry['operator'], $operators, $entry['id']);
            self::assertTrue(str_starts_with($entry['id'], $entry['operator'] . '.'), $entry['id'] . ' must start with its operator id');
        }
    }

    public function testAUserAgentTokenBelongsToOneEntry(): void
    {
        $seen = [];
        foreach (self::entries() as $entry) {
            foreach ($entry['ua_tokens'] as $token) {
                $key = strtolower($token);
                self::assertArrayNotHasKey($key, $seen, $token . ' is claimed by ' . ($seen[$key] ?? '') . ' and ' . $entry['id']);
                $seen[$key] = $entry['id'];
            }
        }
    }

    /**
     * @return iterable<string, array{Entry}>
     */
    public static function entryCases(): iterable
    {
        foreach (self::entries() as $entry) {
            yield $entry['id'] => [$entry];
        }
    }

    /**
     * @param Entry $entry
     */
    #[DataProvider('entryCases')]
    public function testEntryIsConsistent(array $entry): void
    {
        $verification = $entry['verification'];
        $methods      = self::list($verification['methods']);
        $ranges       = self::list($verification['ranges']);

        if ($entry['control_token']) {
            self::assertSame([], $entry['ua_tokens'], 'a control token has no traffic and therefore no User-Agent token');
            self::assertSame([], $methods);
            self::assertNotSame([], $entry['robots_tokens']);
        }

        $hasPrefixRanges = array_filter($ranges, static fn (mixed $range): bool => is_array($range) && ($range['format'] ?? null) === 'prefixes_json') !== [];
        self::assertSame(in_array('ip_ranges', $methods, true), $hasPrefixRanges, 'ip_ranges needs a prefixes_json source and the other way round');

        $hasSail = array_filter($ranges, static fn (mixed $range): bool => is_array($range) && ($range['format'] ?? null) === 'sail_toml') !== [];
        self::assertSame(in_array('sail', $methods, true), $hasSail, 'sail needs a sail_toml source and the other way round');

        self::assertSame(in_array('reverse_dns', $methods, true), self::list($verification['dns_suffixes']) !== [], 'reverse_dns needs DNS suffixes and the other way round');
        self::assertSame(in_array('web_bot_auth', $methods, true), ($verification['signature_agent'] ?? null) !== null, 'web_bot_auth needs a signature agent and the other way round');
        self::assertSame(in_array('ua_token', $methods, true), $methods === ['ua_token'], 'ua_token is the only method of a User-Agent-only entry');

        if (($entry['source']['quality'] ?? null) === 'secondary') {
            self::assertContains('source', $entry['to_confirm'], 'a secondary source must be marked to confirm');
        }
    }

    /**
     * The entries, with the keys the tests read checked for their type.
     *
     * @return list<Entry>
     */
    private static function entries(): array
    {
        $entries = [];
        foreach (self::list(AiCrawlerCatalog::load()['entries']) as $entry) {
            self::assertIsArray($entry);
            self::assertIsString($entry['id']);
            self::assertIsString($entry['operator']);
            self::assertIsBool($entry['control_token']);
            self::assertIsArray($entry['verification']);
            self::assertIsArray($entry['source']);
            $entries[] = [
                'id'            => $entry['id'],
                'operator'      => $entry['operator'],
                'ua_tokens'     => self::strings($entry['ua_tokens']),
                'robots_tokens' => self::strings($entry['robots_tokens']),
                'control_token' => $entry['control_token'],
                'verification'  => $entry['verification'],
                'source'        => $entry['source'],
                'to_confirm'    => self::strings($entry['to_confirm']),
            ];
        }

        return $entries;
    }

    /**
     * @return list<string>
     */
    private static function strings(mixed $value): array
    {
        $strings = [];
        foreach (self::list($value) as $item) {
            self::assertIsString($item);
            $strings[] = $item;
        }

        return $strings;
    }

    /**
     * @return list<mixed>
     */
    private static function list(mixed $value): array
    {
        self::assertIsArray($value);
        self::assertTrue(array_is_list($value));

        return $value;
    }
}
