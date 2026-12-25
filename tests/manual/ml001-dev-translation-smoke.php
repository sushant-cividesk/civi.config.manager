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

  $providers = (new \Civi\ConfigManager\Service\HandlerRegistry())->getHandlers();
  $matches = array_filter($providers, static function ($provider) {
    return $provider->getType() === 'formbuilder-translations';
  });
  ml001Require(count($matches) === 1, 'Translation handler registration failed.');
  $translations = reset($matches);
  $find = static function () use ($translations, $key, $language): array {
    foreach ($translations->iterateExport() as $entry) {
      $row = $entry['data']['item'];
      if ($row['source_key'] === $key && $row['language'] === $language) {
        return $entry;
      }
    }
    throw new RuntimeException('Missing translation export.');
  };
  $entry = $find();
  $file = $entry['filename'];
  ml001Require($entry['data']['item']['string'] === $editedText, 'Missing translated edit.');
  $tmp = tempnam(sys_get_temp_dir(), 'ml001-');
  ml001Require($tmp !== FALSE, 'Cannot allocate private YAML fixture.');
  try {
    $yaml = \Civi\ConfigManager\Util\SimpleYaml::dump($entry['data']);
    ml001Require(file_put_contents($tmp, $yaml) === strlen($yaml), 'Incomplete YAML.');
    $desired = \Civi\ConfigManager\Util\SimpleYaml::parseFile($tmp);
  }
  finally {
    unlink($tmp);
  }
  ml001Require($desired == $entry['data'], 'YAML round trip failed.');
  $desired['item']['string'] = $original['string'];
  $items = [$file => $desired];
  ml001Require(in_array($file, $translations->diff($items)['changed'], TRUE), 'Diff missed edit.');
  ml001Require($translations->validate($items)['valid'], 'Invalid translation YAML.');
  $bad = $desired;
  $bad['item']['source'] .= '-invalid';
  ml001Require(!$translations->validate([$file => $bad])['valid'], 'Accepted forged source.');
  $preview = $translations->import($items, TRUE);
  ml001Require(!$preview['errors'] && $preview['update'] === 1
    && $translationRows()->first()['string'] === $editedText, 'Preview mismatch.');
  $apply = $translations->import($items, FALSE);
  ml001Require(!$apply['errors'] && $apply['update'] === 1
    && $translationRows()->first()['string'] === $original['string'], 'Update mismatch.');
  Translation::delete(FALSE)->addWhere('id', '=', $id)->addWhere('source_key', '=', $key)->execute();
  ml001Require(count($translationRows()) === 0, 'Could not prepare create fixture.');
  $preview = $translations->import($items, TRUE);
  ml001Require(!$preview['errors'] && $preview['create'] === 1
    && count($translationRows()) === 0, 'Create preview mismatch.');
  $apply = $translations->import($items, FALSE);
  ml001Require(!$apply['errors'] && $apply['create'] === 1
    && count($translationRows()) === 1 && $find()['data'] == $desired, 'Create mismatch.');
  $repeat = $translations->import($items, FALSE);
  ml001Require(!$repeat['errors'] && $repeat['skip'] === 1 && !$repeat['create']
    && !$repeat['update'] && !$repeat['delete'], 'Repeat import mismatch.');
  echo "Managed translation YAML, diff, preview, update, create and repeat PASS\n";

  echo json_encode([
    'database' => $db,
    'language' => $language,
    'locale_only_export_stable' => TRUE,
    'translation_record_changed' => TRUE,
    'managed_translation_export_detected_edit' => TRUE,
    'source_form_changed_after_translation_edit' =>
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
