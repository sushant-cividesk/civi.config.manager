<?php

namespace Civi\ConfigManager\Service;

use Civi\Api4\Translation;
use Civi\Api4\TranslationSource;

/**
 * Portable active translations for one registered Afform source string.
 *
 * Source keys are shared across forms. Capture them separately from Afform
 * definitions so a translated edit does not change the source definition.
 */
class AfformTranslationCatalog {

  public function capture(string $key): array {
    $sources = $this->readSources($key);
    if (!$sources) {
      throw new \RuntimeException('Register the original FormBuilder string on this site, then preview again. Importing a translation cannot create its source.');
    }
    if (count($sources) !== 1) {
      throw new \RuntimeException('Multiple sources match this translation. Resolve the duplicate registrations before retrying.');
    }
    $source = reset($sources);
    if (($source['entity'] ?? NULL) !== 'afform'
      || ($source['source_key'] ?? NULL) !== $key
      || !is_string($source['source'] ?? NULL)
      || $this->sourceKey($source['source']) !== $key) {
      throw new \RuntimeException('Translation source identity is not portable.');
    }

    $translations = [];
    foreach ($this->readActiveTranslations($key) as $record) {
      $language = $record['language'] ?? NULL;
      if (!is_string($language) || !preg_match('/^[a-z]{2,3}_[A-Z]{2}$/D', $language)
        || !is_string($record['string'] ?? NULL)
        || isset($translations[$language])) {
        throw new \RuntimeException('Invalid or ambiguous active translation.');
      }
      $translations[$language] = $record['string'];
    }
    ksort($translations, SORT_STRING);

    return [
      'schema_version' => 1,
      'type' => 'afform-translation-source',
      'source_key' => $key,
      'source' => $source['source'],
      'translations' => $translations,
    ];
  }

  /**
   * Plan portable changes. Missing languages on the source never imply delete.
   */
  public function preview(array $desired): array {
    $key = $desired['source_key'] ?? NULL;
    if (!is_string($key) || $key === '' || ($desired['schema_version'] ?? NULL) !== 1
      || ($desired['type'] ?? NULL) !== 'afform-translation-source'
      || !is_string($desired['source'] ?? NULL)
      || $this->sourceKey($desired['source']) !== $key
      || !is_array($desired['translations'] ?? NULL)
      || array_diff(array_keys($desired), ['schema_version', 'type', 'source_key', 'source', 'translations'])) {
      throw new \RuntimeException('Invalid translation catalog document.');
    }
    $current = $this->capture($key);
    if ($current['source'] !== $desired['source']) {
      throw new \RuntimeException('Target translation source does not match.');
    }

    $counts = ['create' => 0, 'update' => 0, 'skip' => 0, 'delete' => 0];
    foreach ($desired['translations'] as $language => $string) {
      if (!is_string($language) || !preg_match('/^[a-z]{2,3}_[A-Z]{2}$/D', $language)
        || !is_string($string)) {
        throw new \RuntimeException('Invalid translation language or text.');
      }
      $operation = !array_key_exists($language, $current['translations'])
        ? 'create'
        : ($current['translations'][$language] === $string ? 'skip' : 'update');
      $counts[$operation]++;
    }
    return $counts;
  }

  protected function sourceKey(string $source): string {
    return \CRM_Core_BAO_TranslationSource::createGuid($source);
  }

  protected function readSources(string $key): array {
    return (array) TranslationSource::get(FALSE)
      ->addSelect('source_key', 'source', 'entity')
      ->addWhere('source_key', '=', $key)
      ->execute();
  }

  protected function readActiveTranslations(string $key): array {
    return (array) Translation::get(FALSE)
      ->addSelect('language', 'string')
      ->addWhere('source_key', '=', $key)
      ->addWhere('status_id:name', '=', 'active')
      ->execute();
  }

}
