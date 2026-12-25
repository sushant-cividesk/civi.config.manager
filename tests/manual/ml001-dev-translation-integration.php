<?php

/**
 * ML-001 real translation-only edit evidence.
 *
 * Creates token-owned TranslationSource and Translation fixtures on DEV.
 * Afform is supplied in memory. No Saved Config files are written.
 */

declare(strict_types=1);

use Civi\Api4\Translation;
use Civi\Api4\TranslationSource;
use Civi\ConfigManager\Handler\GenericApi4CollectionHandler;

if (getenv('ML001_TRANSLATION_TEST') !== 'YES_DEV_ONLY') {
  throw new RuntimeException('Explicit DEV-only opt-in required.');
}

if (realpath(getcwd()) !== realpath('/var/www/html/build/dcivi-dev/web')) {
  throw new RuntimeException('Incorrect DEV webroot.');
}

\Drupal::service('civicrm')->initialize();

$db = CRM_Core_DAO::singleValueQuery('SELECT DATABASE()');

if ($db !== 'dcividevcivi_mohr5') {
  throw new RuntimeException('Incorrect DEV database.');
}

function ml001Require(bool $condition, string $message): void {
  if (!$condition) {
    throw new RuntimeException($message);
  }
}

$token = bin2hex(random_bytes(8));
$name = 'afMl001Translation' . $token;
$source = 'ML001 source ' . $token;
$key = CRM_Core_BAO_TranslationSource::createGuid($source);
$language = 'hi_IN';

$sourceRows = static function () use ($key) {
  return TranslationSource::get(FALSE)
    ->addWhere('source_key', '=', $key)
    ->execute();
};

$translationRows = static function () use ($key) {
  return Translation::get(FALSE)
    ->addWhere('source_key', '=', $key)
    ->execute();
};

ml001Require(count($sourceRows()) === 0, 'Source key collision.');
ml001Require(count($translationRows()) === 0, 'Translation key collision.');

echo "DEV guard PASS: $db\n";
echo "Disposable token: $token\n";
echo "Source key: $key\n";

$handler = new GenericApi4CollectionHandler(
  'formbuilder-afforms',
  'FormBuilder Afforms',
  'formbuilder/afforms',
  'Afform',
  ['name', 'title', 'type', 'is_active', 'layout'],
  ['name' => 'ASC'],
  140,
  'afforms.yml',
  TRUE
);

$handler->setDeleteMissingEnabled(FALSE);

$listener = static function ($event) use ($name, $source): void {
  $event->afforms[] = [
    'name' => $name,
    'type' => 'system',
    'title' => ts($source),
    'layout' => '<div>' . htmlspecialchars($source) . '</div>',
    'is_active' => TRUE,
  ];
};

$export = static function () use ($handler, $name): array {
  foreach ($handler->iterateExport() as $row) {
    if (($row['data']['item']['name'] ?? NULL) === $name) {
      return $row;
    }
  }
  throw new RuntimeException('Fixture missing from export.');
};

$dispatcher = \Civi::dispatcher();
$locale = \Civi\Core\Locale::detect();

$dispatcher->addListener('civi.afform.get', $listener);

try {
  TranslationSource::create(FALSE)
    ->addValue('source', $source)
    ->addValue('source_key', $key)
    ->addValue('context_key',
      CRM_Core_BAO_TranslationSource::createGuid($name))
    ->addValue('entity', 'afform')
    ->execute();

  $translation = Translation::create(FALSE)
    ->addValue('source_key', $key)
    ->addValue('language', $language)
    ->addValue('status_id:name', 'active')
    ->addValue('string', 'परीक्षण ' . $token)
    ->execute()
    ->first();

  $id = (int) ($translation['id'] ?? 0);

  ml001Require($id > 0, 'Translation creation failed.');

  $catalog = new \Civi\ConfigManager\Service\AfformTranslationCatalog();
  $catalogBefore = $catalog->capture($key);

  $original = $translationRows()->first();

  \Civi\Core\Locale::negotiate('en_US')->apply();
  $english = $export();

  \Civi\Core\Locale::negotiate($language)->apply();
  $hindi = $export();

  ml001Require(
    $english['data'] === $hindi['data'],
    'False locale-only export difference.'
  );

  echo "Locale-only stability PASS\n";

  $editedText = 'संशोधित परीक्षण ' . $token;

  Translation::update(FALSE)
    ->addWhere('id', '=', $id)
    ->addWhere('source_key', '=', $key)
    ->addValue('string', $editedText)
    ->execute();

  $updated = $translationRows()->first();

  ml001Require(
    ($updated['string'] ?? NULL) === $editedText
    && ($original['string'] ?? NULL) !== $editedText,
    'Independent translation edit verification failed.'
  );

  echo "Real translation edit PASS\n";

  $edited = $export();

  $catalogAfter = $catalog->capture($key);

  ml001Require(
    $catalogBefore !== $catalogAfter,
    'Translation catalog did not detect the translated edit'
  );

  ml001Require(
    $catalog->preview($catalogBefore) === [
      'create' => 0,
      'update' => 1,
      'skip' => 0,
      'delete' => 0,
    ],
    'Translation update preview mismatch'
  );

  ml001Require(
    $catalog->preview($catalogAfter) === [
      'create' => 0,
      'update' => 0,
      'skip' => 1,
      'delete' => 0,
    ],
    'Translation idempotency preview mismatch'
  );

  echo "Translation catalog change detection PASS\n";
  echo "Translation catalog preview PASS\n";
  echo "Translation catalog idempotency PASS\n";

  // Exercise the same registered handler used by Configuration Manager.
  $handler = NULL;

  $registry = new \Civi\ConfigManager\Service\HandlerRegistry();

  foreach ($registry->getHandlers() as $candidate) {
    if ($candidate->getType() === 'formbuilder-translations') {
      $handler = $candidate;
      break;
    }
  }

  ml001Require(
    $handler !== NULL,
    'ML001_INTEGRATION_RED: translation handler not registered'
  );

  $language = array_key_first($catalogAfter['translations']);
  $document = NULL;
  $filename = NULL;

  foreach ($handler->export() as $entry) {
    $item = $entry['data']['item'] ?? [];

    if (($item['source_key'] ?? NULL) === $key
      && ($item['language'] ?? NULL) === $language) {
      $document = $entry['data'];
      $filename = $entry['filename'];
      break;
    }
  }

  ml001Require(
    $document !== NULL,
    'Translation fixture missing from managed export'
  );

  ml001Require(
    $document['item']['string'] ===
      $catalogAfter['translations'][$language],
    'Managed export did not include the translated edit'
  );

  echo "Managed translation export PASS\n";

  $desired = $document;
  $desired['item']['string'] =
    $catalogBefore['translations'][$language];

  $items = [$filename => $desired];

  $diff = $handler->diff($items);

  ml001Require(
    in_array($filename, $diff['changed'], TRUE),
    'Managed Diff did not detect the changed translation'
  );

  echo "Managed translation Diff PASS\n";

  $validation = $handler->validate($items);

  ml001Require(
    !empty($validation['valid']),
    'Translation document validation failed'
  );

  $preview = $handler->import($items, TRUE);

  ml001Require(
    empty($preview['errors'])
    && (int) $preview['update'] === 1,
    'Translation update preview failed'
  );

  ml001Require(
    $catalog->capture($key) === $catalogAfter,
    'Preview unexpectedly modified the translation'
  );

  echo "Managed translation preview PASS\n";

  $result = $handler->import($items, FALSE);

  ml001Require(
    empty($result['errors'])
    && (int) $result['update'] === 1,
    'Translation import failed'
  );

  ml001Require(
    $catalog->capture($key) === $catalogBefore,
    'Imported translation does not match expected data'
  );

  echo "Managed translation import PASS\n";

  $repeat = $handler->import($items, TRUE);

  ml001Require(
    empty($repeat['errors'])
    && (int) $repeat['update'] === 0
    && (int) $repeat['skip'] === 1,
    'Repeated import is not idempotent'
  );

  echo "Managed translation round-trip PASS\n";


  echo json_encode([
    'database' => $db,
    'language' => $language,
    'locale_only_export_stable' => TRUE,
    'translation_record_changed' => TRUE,
    'translation_change_detected_in_export' =>
      $english['data'] !== $edited['data'],
    'cross_site_import' => 'NOT_TESTED',
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;

}
finally {
  $dispatcher->removeListener('civi.afform.get', $listener);

  try {
    foreach ($translationRows() as $row) {
      Translation::delete(FALSE)
        ->addWhere('id', '=', (int) $row['id'])
        ->addWhere('source_key', '=', $key)
        ->execute();
    }

    foreach ($sourceRows() as $row) {
      TranslationSource::delete(FALSE)
        ->addWhere('id', '=', (int) $row['id'])
        ->addWhere('source_key', '=', $key)
        ->execute();
    }

    ml001Require(
      count($translationRows()) === 0
      && count($sourceRows()) === 0,
      'Fixture cleanup incomplete: ' . $token
    );

    echo "Fixture cleanup PASS\n";
  }
  finally {
    $locale->apply();
  }
}
