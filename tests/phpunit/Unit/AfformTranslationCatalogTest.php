<?php

declare(strict_types=1);

namespace Civi\ConfigManager\Tests\Unit;

use Civi\ConfigManager\Service\AfformTranslationCatalog;
use PHPUnit\Framework\TestCase;

final class AfformTranslationCatalogTest extends TestCase {

  public function testPortableCaptureAndPreview(): void {
    $catalog = new AfformTranslationCatalogFixture();
    $original = $catalog->capture('source-key');
    $catalog->rows[0]['string'] = 'संशोधित';
    $edited = $catalog->capture('source-key');

    self::assertNotSame($original, $edited);
    self::assertSame(
      ['create' => 0, 'update' => 1, 'skip' => 0, 'delete' => 0],
      $catalog->preview($original)
    );
    self::assertSame(
      ['create' => 0, 'update' => 0, 'skip' => 1, 'delete' => 0],
      $catalog->preview($edited)
    );

    $edited['translations']['fr_FR'] = 'Bonjour';
    self::assertSame(
      ['create' => 1, 'update' => 0, 'skip' => 1, 'delete' => 0],
      $catalog->preview($edited)
    );

    $edited['translations'] = [];
    self::assertSame(
      ['create' => 0, 'update' => 0, 'skip' => 0, 'delete' => 0],
      $catalog->preview($edited)
    );
  }

  public function testDuplicateActiveLanguageFailsClosed(): void {
    $catalog = new AfformTranslationCatalogFixture();
    $catalog->rows[] = $catalog->rows[0];
    $this->expectException(\RuntimeException::class);
    $catalog->capture('source-key');
  }

  public function testMissingSourceExplainsRecovery(): void {
    $catalog = new AfformTranslationCatalogFixture();
    $document = $catalog->capture('source-key');
    $catalog->missing = TRUE;
    $this->expectException(\RuntimeException::class);
    $this->expectExceptionMessage('Register the original FormBuilder string');
    $catalog->preview($document);
  }

  public function testMissingOrUnrelatedSourceFailsClosed(): void {
    $catalog = new AfformTranslationCatalogFixture();
    $catalog->entity = 'unrelated';
    $this->expectException(\RuntimeException::class);
    $catalog->capture('source-key');
  }

}

final class AfformTranslationCatalogFixture extends AfformTranslationCatalog {

  public bool $missing = FALSE;
  public array $rows = [['language' => 'hi_IN', 'string' => 'परीक्षण']];
  public string $entity = 'afform';

  protected function sourceKey(string $source): string {
    return $source === 'Source' ? 'source-key' : 'other-key';
  }

  protected function readSources(string $key): array {
    return $this->missing ? [] : [['source_key' => 'source-key', 'source' => 'Source', 'entity' => $this->entity]];
  }

  protected function readActiveTranslations(string $key): array {
    return $this->rows;
  }

}
