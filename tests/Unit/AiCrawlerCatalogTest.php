<?php

declare(strict_types=1);

namespace Nowo\AiCrawlerCatalog\Tests\Unit;

use JsonException;
use Nowo\AiCrawlerCatalog\AiCrawlerCatalog;
use Nowo\AiCrawlerCatalog\Exception\CatalogUnreadableException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function file_put_contents;
use function is_file;
use function sys_get_temp_dir;
use function tempnam;
use function unlink;

#[CoversClass(AiCrawlerCatalog::class)]
#[CoversClass(CatalogUnreadableException::class)]
final class AiCrawlerCatalogTest extends TestCase
{
    private ?string $file = null;

    protected function tearDown(): void
    {
        if ($this->file !== null && is_file($this->file)) {
            unlink($this->file);
        }
    }

    public function testPathsPointAtTheShippedFiles(): void
    {
        self::assertFileExists(AiCrawlerCatalog::dataPath());
        self::assertFileExists(AiCrawlerCatalog::schemaPath());
        self::assertStringEndsWith('/data/catalog.json', AiCrawlerCatalog::dataPath());
        self::assertStringEndsWith('/schema/catalog.schema.json', AiCrawlerCatalog::schemaPath());
    }

    public function testLoadsTheBundledCatalog(): void
    {
        $data = AiCrawlerCatalog::load();

        self::assertSame(AiCrawlerCatalog::SCHEMA_VERSION, $data['schema_version']);
        self::assertIsArray($data['entries']);
        self::assertNotEmpty($data['entries']);
    }

    public function testMissingFileIsRefused(): void
    {
        $this->expectException(CatalogUnreadableException::class);
        $this->expectExceptionMessage('cannot be read');

        AiCrawlerCatalog::load(sys_get_temp_dir() . '/nowo-ai-crawler-catalog-missing.json');
    }

    public function testInvalidJsonIsRefusedWithTheCause(): void
    {
        try {
            AiCrawlerCatalog::load($this->write('{"schema_version": 1,'));
            self::fail('Invalid JSON was accepted.');
        } catch (CatalogUnreadableException $exception) {
            self::assertStringContainsString('not valid JSON', $exception->getMessage());
            self::assertInstanceOf(JsonException::class, $exception->getPrevious());
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function unsupported(): iterable
    {
        yield 'other version' => ['{"schema_version": 2}', 'schema version 2'];
        yield 'no version' => ['{"entries": []}', 'schema version none'];
        yield 'version as string' => ['{"schema_version": "1"}', 'schema version none'];
        yield 'not an object' => ['"catalog"', 'schema version none'];
    }

    #[DataProvider('unsupported')]
    public function testOtherSchemaVersionsAreRefused(string $json, string $message): void
    {
        $this->expectException(CatalogUnreadableException::class);
        $this->expectExceptionMessage($message);

        AiCrawlerCatalog::load($this->write($json));
    }

    private function write(string $content): string
    {
        $file = tempnam(sys_get_temp_dir(), 'aicc');
        self::assertIsString($file);
        file_put_contents($file, $content);
        $this->file = $file;

        return $file;
    }
}
