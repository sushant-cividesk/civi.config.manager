<?php

use Civi\Api4\Translation;
use Civi\Api4\TranslationSource;
use Civi\ConfigManager\Service\HandlerRegistry;
use Civi\ConfigManager\Util\SimpleYaml;

$check = static function ($ok, string $message): void {
  if (!$ok) {
    throw new RuntimeException($message);
  }
};
$site = getenv('ML001_SITE');
$token = getenv('ML001_TOKEN');
$work = getenv('ML001_WORK');
$databases = ['dev' => 'dcividevcivi_mohr5', 'stage' => 'dcivistagecivi_jwy32'];
$check(getenv('ML001_PAIR') === 'YES_DEV_STAGE_ONLY' && isset($databases[$site])
  && getcwd() === "/var/www/html/build/dcivi-$site/web"
  && preg_match('/^[a-f0-9]{32}$/D', $token)
  && preg_match('#^/tmp/ml001\.[a-zA-Z0-9]{10}$#D', $work)
  && realpath($work) === $work && (fileperms($work) & 0777) === 0700,
  'Invalid site, token, opt-in or private directory.');
\Drupal::service('civicrm')->initialize();
$check(CRM_Core_DAO::singleValueQuery('SELECT DATABASE()') === $databases[$site], 'Unexpected database.');
$handlers = array_filter((new HandlerRegistry())->getHandlers(), static function ($handler) {
  return $handler->getType() === 'formbuilder-translations';
});
$check(count($handlers) === 1, 'Missing or duplicate translation handler.');
$handler = reset($handlers);
$source = 'ML001 pair ' . $token;
$key = CRM_Core_BAO_TranslationSource::createGuid($source);
$file = hash('sha256', $key) . '.hi_IN.yml';
$rows = static function ($api) use ($key): array {
  return (array) $api::get(FALSE)->addWhere('source_key', '=', $key)->execute();
};
$check(!$rows(TranslationSource::class) && !$rows(Translation::class), 'Fixture collision.');
echo "$site fixture $token\n";

$export = static function () use ($handler, $file): array {
  foreach ($handler->iterateExport() as $entry) {
    if ($entry['filename'] === $file) {
      return $entry['data'];
    }
  }
  throw new RuntimeException('Missing fixture export.');
};

try {
  $documents = [];
  $texts = ['create' => "परीक्षण $token", 'update' => "संशोधित $token"];
  if ($site === 'stage') {
    foreach ($texts as $operation => $text) {
      $document = SimpleYaml::parseFile("$work/$operation.yml");
      $item = $document['item'];
      // Never let the transfer file choose a write target.
      $check($item['source_key'] === $key && $item['source'] === $source
        && $item['language'] === 'hi_IN' && $item['string'] === $text, 'Unexpected fixture data.');
      $documents[$operation] = [$file => $document];
    }
    $blocked = $handler->import($documents['create'], TRUE);
    $check(!$blocked['ok'] && strpos($blocked['errors'][0]['message'] ?? '', 'Register the original') !== FALSE
      && !$rows(Translation::class), 'Missing source did not block preview.');
    echo "Missing source blocked PASS\n";
  }

  $registered = TranslationSource::create(FALSE)
    ->addValue('source', $source)->addValue('source_key', $key)
    ->addValue('context_key', CRM_Core_BAO_TranslationSource::createGuid('afPair' . $token))
    ->addValue('entity', 'afform')->execute()->first();
  $id = (int) ($registered['id'] ?? 0);
  $check($id > 0, 'Source registration failed.');
  if ($site === 'dev') {
    foreach ($texts as $operation => $text) {
      $action = $operation === 'create'
        ? Translation::create(FALSE)->addValue('source_key', $key)
          ->addValue('language', 'hi_IN')->addValue('status_id:name', 'active')
        : Translation::update(FALSE)->addWhere('source_key', '=', $key)->addWhere('language', '=', 'hi_IN');
      $action->addValue('string', $text)->execute();
      $yaml = SimpleYaml::dump($export());
      $check(file_put_contents("$work/$operation.yml", $yaml) === strlen($yaml), 'Incomplete export.');
    }
  }
  else {
    $devId = (int) file_get_contents("$work/dev.ok");
    $check($devId > 0 && $devId !== $id, 'Different source IDs required. Check the DEV and STAGE fixtures.');
    $documents['skip'] = $documents['update'];
    foreach ($documents as $operation => $items) {
      $before = $rows(Translation::class);
      $check($handler->validate($items)['valid'], 'Invalid DEV export.');
      foreach ([TRUE, FALSE] as $preview) {
        $result = $handler->import($items, $preview);
        $check($result['ok'] && $result[$operation] === 1 && $result['delete'] === 0
          && $result['create'] + $result['update'] + $result['skip'] === 1, "Unexpected $operation result.");
        if ($preview || $operation === 'skip') {
          $check($rows(Translation::class) === $before, 'Preview or repeat changed stored data.');
        }
      }
      $check(count($rows(Translation::class)) === 1 && $export() == $items[$file], 'Re-export mismatch.');
      echo "STAGE $operation PASS\n";
    }
  }
}
finally {
  foreach ([Translation::class, TranslationSource::class] as $api) {
    foreach ($rows($api) as $row) {
      $check($row['source_key'] === $key, 'Refusing unrelated cleanup.');
      $api::delete(FALSE)->addWhere('id', '=', (int) $row['id'])->addWhere('source_key', '=', $key)->execute();
    }
    $check(!$rows($api), "Cleanup incomplete for $token");
  }
  echo "$site cleanup PASS\n";
}
$check(file_put_contents("$work/$site.ok", (string) $id) > 0, 'Missing completion marker.');
