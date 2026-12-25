<?php
namespace Civi\ConfigManager\Handler;

use Civi\ConfigManager\Service\AfformTranslationCatalog;

/**
 * ML-001: shared Afform strings have their own scope and no delete phase.
 */
class AfformTranslationHandler extends AbstractHandler implements StreamingHandlerInterface, StreamingImportHandlerInterface {

  /**
   * @var bool
   */
  private bool $writeEnabled = TRUE;

  public function getType(): string {
    return 'formbuilder-translations';
  }

  public function getLabel(): string {
    return 'FormBuilder Translations (shared strings)';
  }

  public function getDirectory(): string {
    return 'formbuilder/translations';
  }

  public function getWeight(): int {
    return 141;
  }

  public function setImportWriteEnabled(bool $enabled): self {
    $this->writeEnabled = $enabled;
    return $this;
  }

  public function getProviderMetadata(): array {
    return [
      'owner' => 'civi.config.manager',
      'api_version' => 'api4',
      'entity' => 'Translation',
      'actions' => ['read' => TRUE, 'create' => TRUE, 'update' => TRUE, 'delete' => FALSE],
      'field_names' => ['source_key', 'source', 'language', 'string'],
      'identity_fields' => ['source_key', 'language'],
      'reference_fields' => ['source_key'],
      'sensitive_fields' => [],
      'runtime_fields' => ['id'],
      'management_capability' => 'managed_no_delete',
      'identity_evidence' => 'reviewed_adapter',
      'metadata_completeness' => 'declared',
    ];
  }

  public function getRuntimeAvailability(): array {
    $result = $this->combineApi4ManagementAvailability([
      $this->api4ManagementAvailability('TranslationSource', ['get']),
      $this->api4ManagementAvailability('Translation', ['get', 'create', 'update']),
    ], $this->getLabel());
    if (!is_callable(['CRM_Core_BAO_TranslationSource', 'createGuid'])) {
      return ['available' => FALSE, 'management_capability' => 'unavailable', 'reason' => 'Translation source identity unavailable.'];
    }
    if ($result['management_capability'] === 'full') {
      $result['management_capability'] = 'managed_no_delete';
      $result['reason'] = 'Shared across forms. Requires matching registered Afform sources. No automatic deletion.';
    }
    return $result;
  }

  public function export(): array {
    return iterator_to_array($this->iterateExport(), FALSE);
  }

  public function iterateExport(): iterable {
    $catalog = new AfformTranslationCatalog();
    foreach ($this->api4Iterate('TranslationSource', [['entity', '=', 'afform']], ['id', 'source_key'], ['id' => 'ASC']) as $row) {
      $data = $catalog->capture($row['source_key']);
      foreach ($data['translations'] as $language => $string) {
        yield $this->entry($data['source_key'], $data['source'], $language, $string);
      }
    }
  }

  private function entry(string $key, string $source, string $language, string $string): array {
    $identity = $key . ':' . $language;
    return [
      'filename' => hash('sha256', $key) . '.' . $language . '.yml',
      'data' => [
        'schema_version' => 1,
        'type' => $this->getType() . '.item',
        'entity' => 'Translation',
        'identity_key' => $identity,
        'dependencies' => [],
        'item' => ['source_key' => $key, 'source' => $source, 'language' => $language, 'string' => $string],
      ],
    ];
  }

  private function plan(string $file, array $document): string {
    $row = $document['item'] ?? NULL;
    foreach (['source_key', 'source', 'language', 'string'] as $field) {
      if (!is_string($row[$field] ?? NULL)) {
        throw new \RuntimeException('Missing or invalid translation field: ' . $field);
      }
    }
    $expected = $this->entry($row['source_key'], $row['source'], $row['language'], $row['string']);
    $canonical = $expected['data'];
    ksort($canonical);
    ksort($document);
    ksort($canonical['item']);
    ksort($document['item']);
    if ($file !== $expected['filename'] || $document !== $canonical) {
      throw new \RuntimeException('Invalid translation identity, filename or document fields.');
    }
    $counts = (new AfformTranslationCatalog())->preview([
      'schema_version' => 1,
      'type' => 'afform-translation-source',
      'source_key' => $row['source_key'],
      'source' => $row['source'],
      'translations' => [$row['language'] => $row['string']],
    ]);
    return $counts['create'] ? 'create' : ($counts['update'] ? 'update' : 'skip');
  }

  public function validate(array $items): array {
    $result = $this->import($items, TRUE);
    return ['type' => $this->getType(), 'valid' => $result['ok'], 'errors' => $result['errors'], 'warnings' => [], 'count' => count($items)];
  }

  public function import(array $items, bool $dryRun = TRUE): array {
    return $this->importIterable($items, $dryRun);
  }

  public function importIterable(iterable $items, bool $dryRun = TRUE): array {
    $result = ['type' => $this->getType(), 'status' => $dryRun ? 'dry_run' : 'applied', 'dry_run' => $dryRun, 'create' => 0, 'update' => 0, 'skip' => 0, 'delete' => 0, 'errors' => [], 'warnings' => [], 'ok' => TRUE];
    if (!$this->writeEnabled && !$dryRun) {
      return $result;
    }
    foreach ($items as $file => $document) {
      try {
        $operation = $this->plan($file, $document);
        if (!$dryRun && $operation !== 'skip') {
          $this->writeTranslation($document['item'], $operation);
          if ($this->plan($file, $document) !== 'skip') {
            throw new \RuntimeException('Translation write could not be verified.');
          }
        }
        $result[$operation]++;
      }
      catch (\Throwable $e) {
        $result['errors'][] = ['file' => $file, 'message' => $e->getMessage()];
        $result['ok'] = FALSE;
        $result['status'] = 'error';
        if (!$dryRun) {
          break;
        }
      }
    }
    return $result;
  }

  private function writeTranslation(array $row, string $operation): void {
    $where = [['source_key', '=', $row['source_key']], ['language', '=', $row['language']], ['status_id:name', '=', 'active']];
    $rows = $this->api4Get('Translation', $where, ['id', 'source_key', 'language', 'string']);
    if ($operation === 'create' && !$rows) {
      $saved = $this->api4Create('Translation', [
        'source_key' => $row['source_key'],
        'language' => $row['language'],
        'status_id:name' => 'active',
        'string' => $row['string'],
      ]);
      if (empty($saved['id'])) {
        throw new \RuntimeException('Translation creation returned no ID.');
      }
      return;
    }
    if ($operation !== 'update' || count($rows) !== 1 || empty($rows[0]['id'])
      || $rows[0]['source_key'] !== $row['source_key'] || $rows[0]['language'] !== $row['language']) {
      throw new \RuntimeException('Translation target changed or is ambiguous. Preview again.');
    }
    $where[] = ['id', '=', $rows[0]['id']];
    $where[] = ['string', '=', $rows[0]['string']];
    if (count($this->api4Update('Translation', $where, ['string' => $row['string']])) !== 1) {
      throw new \RuntimeException('Expected one active translation update.');
    }
  }

}
