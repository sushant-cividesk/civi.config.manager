<?php

use Civi\Api4\Translation;
use Civi\Api4\TranslationSource;
use Civi\ConfigManager\Service\AfformTranslationCatalog;
use Civi\ConfigManager\Service\ConfigIdentity;
use Civi\ConfigManager\Service\ConfigManager;
use Civi\ConfigManager\Service\ConfigScope;
use Civi\ConfigManager\Service\HandlerRegistry;
use Civi\ConfigManager\Service\ImportPlanStore;
use Civi\ConfigManager\Service\StateStore;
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
// Read from a separate Drupal bootstrap while the parent still owns cleanup.
if (getenv('ML001_FRESH_READ') === 'YES') {
  $check($site === 'stage', 'Fresh-read phase requires STAGE.');
  $actual = (new AfformTranslationCatalog())->capture($key);
  $check($actual['source'] === $source && $actual['translations'] === [
    'fr_FR' => "Témoin $token",
    'hi_IN' => "संशोधित $token",
  ], 'Fresh request did not see the expected translated values.');
  echo "Fresh STAGE translation read PASS\n";

  // CiviCRM resolves shared TranslationSource strings through ts(). The
  // fixture hook uses that same lookup and is removed before returning.
  $name = 'afPair' . $token;
  $dispatcher = \Civi::dispatcher();
  $locale = \Civi\Core\Locale::detect();
  $listener = static function ($event) use ($name, $source): void {
    $event->afforms[] = [
      'name' => $name,
      'type' => 'system',
      'title' => ts($source),
      'layout' => '<div>' . htmlspecialchars($source, ENT_QUOTES, 'UTF-8') . '</div>',
      'is_active' => TRUE,
    ];
  };
  $dispatcher->addListener('civi.afform.get', $listener);
  try {
    foreach (['en_US' => $source] + $actual['translations'] as $language => $expected) {
      $negotiated = \Civi\Core\Locale::negotiate($language);
      $check($negotiated && $negotiated->nominal === $language, "STAGE cannot negotiate $language.");
      $form = \Civi\Api4\Afform::get(FALSE)->addSelect('name', 'title')
        ->setLanguage($language)->addWhere('name', '=', $name)->execute()->first();
      $check(($form['title'] ?? NULL) === $expected, "Fresh Afform title lookup mismatch for $language.");
      echo "Fresh Afform title $language PASS\n";
    }
  }
  finally {
    $dispatcher->removeListener('civi.afform.get', $listener);
    $locale->apply();
  }
  $check(file_put_contents("$work/fresh.ok", $token) === strlen($token), 'Missing fresh-read marker.');
  return;
}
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

    // Use the real review service with private files and process-only scope.
    $root = "$work/sync";
    $directory = $handler->getDirectory();
    $check($directory === 'formbuilder/translations', 'Unexpected provider directory.');
    $check(mkdir("$root/$directory", 0700, TRUE), 'Cannot create private sync directory.');
    $path = "$root/$directory/$file";
    $type = $handler->getType();
    $registry = new class($handler) extends HandlerRegistry {
      private $only;

      public function __construct($handler) {
        $this->only = $handler;
      }

      public function getHandlers(): array {
        return [$this->only];
      }
    };
    $scope = new class extends ConfigScope {
      public array $policies;

      public function getPolicies(): array {
        return $this->policies;
      }

      public function persistResolvedMatches(string $type, array $partition): void {
        // The private manifest carries the portable selector. Do not persist
        // disposable selector mappings to the site's settings.
      }
    };
    $scope->policies = [$type => ['mode' => 'selected', 'selectors' => ["path:$directory/$file"]]];
    $manager = new class($registry, $scope, new ImportPlanStore("$work/plans")) extends ConfigManager {
      public string $privateRoot;

      public function getSyncDir(): string {
        return $this->privateRoot;
      }

      public function getSiteIdentifier(): string {
        return 'ml001-disposable';
      }

      public function diff(array $typeFilter = []): array {
        // A full site scan clears the object-state index and writes health.
        // Restrict this disposable review to the real provider under test.
        if (!$this->hasManagedScopeConfigured() || $this->isInitialExportRequired()) {
          throw new RuntimeException('Disposable diff requires a managed scope and prepared YAML.');
        }
        return parent::diff($typeFilter ?: ['formbuilder-translations']);
      }
    };
    $manager->privateRoot = $root;
    $check(file_put_contents("$root/manifest.yml", SimpleYaml::dump([
      'schema_version' => 1,
      'site_id' => $manager->getSiteIdentifier(),
    ])) > 0, 'Cannot write private manifest.');
    $stored = $rows(Translation::class);
    $target = reset($stored);
    $change = static function (string $value) use ($target, $key): void {
      Translation::update(FALSE)->addWhere('id', '=', (int) $target['id'])
        ->addWhere('source_key', '=', $key)->addWhere('language', '=', 'hi_IN')
        ->addValue('string', $value)->execute();
    };
    foreach (['Saved Config', 'Current CiviCRM'] as $side) {
      $check(copy("$work/create.yml", $path), 'Cannot prepare private YAML.');
      $preview = $manager->createImportReviewPlan([$type]);
      $check(!empty($preview['review_plan_ready']) && $preview['result_accounting']['updated'] === 1
        && $rows(Translation::class) === $stored, 'Expected one reviewed update with no writes.');
      $planId = $preview['plan_id'];
      try {
        $plan = $manager->validateImportReviewPlan($planId, [$type], TRUE);
        $check($plan['apply_types'] === [$type], 'Unexpected plan scope.');
        if ($side === 'Saved Config') {
          $check(copy("$work/update.yml", $path), 'Cannot simulate YAML change.');
        }
        else {
          $change("Concurrent edit $token");
        }
        $beforeCheck = $rows(Translation::class);
        try {
          $manager->applyImportReviewPlan($planId, NULL, [$type]);
          throw new RuntimeException("Accepted stale $side plan.");
        }
        catch (RuntimeException $e) {
          if (strpos($e->getMessage(), "$side changed after preview") === FALSE) {
            throw $e;
          }
        }
        $check($rows(Translation::class) === $beforeCheck, 'Review changed the translation.');
        echo "Rejected stale $side plan PASS\n";
      }
      finally {
        $manager->discardImportReviewPlan($planId);
      }
    }

    // A reviewed apply records the accepted YAML in local SQL state. Check
    // that the exact fixture identity is unused, then clean only those rows.
    $identity = (new ConfigIdentity())->identify($type, $documents['create'][$file], $file);
    $params = [
      1 => [$identity['provider_key'], 'String'],
      2 => [$identity['identity_hash'], 'String'],
    ];
    $tables = [StateStore::BASELINE_TABLE, StateStore::OBJECT_TABLE];
    $where = ' WHERE provider_key = %1 AND identity_hash = %2';
    (new StateStore())->ensureSchema();
    foreach ($tables as $table) {
      $check((int) CRM_Core_DAO::singleValueQuery('SELECT COUNT(*) FROM ' . $table . $where, $params) === 0,
        'Disposable synchronization state collision.');
    }
    $health = \Civi::settings()->get('civicfg_last_health');
    try {
      // Keep a second language on the same shared source outside selected
      // scope. The review must preserve it even when absent from Saved Config.
      Translation::create(FALSE)->addValue('source_key', $key)
        ->addValue('language', 'fr_FR')->addValue('status_id:name', 'active')
        ->addValue('string', "Témoin $token")->execute();
      $sibling = static function () use ($key): array {
        return (array) Translation::get(FALSE)->addWhere('source_key', '=', $key)
          ->addWhere('language', '=', 'fr_FR')->execute();
      };
      $siblingBefore = $sibling();
      $check(count($siblingBefore) === 1, 'Missing unselected language fixture.');
      Translation::delete(FALSE)->addWhere('id', '=', (int) $target['id'])
        ->addWhere('source_key', '=', $key)->addWhere('language', '=', 'hi_IN')->execute();

      foreach (['create' => 'created', 'update' => 'updated', 'skip' => 'unchanged'] as $operation => $counter) {
        $payload = $operation === 'create' ? 'create' : 'update';
        $check(copy("$work/$payload.yml", $path), 'Cannot prepare reviewed YAML.');
        $before = $rows(Translation::class);
        $preview = $manager->createImportReviewPlan([$type]);
        $check(!empty($preview['review_plan_ready']) && $preview['result_accounting'][$counter] === 1
          && $preview['result_accounting']['removed'] === 0
          && $rows(Translation::class) === $before, "Reviewed $operation preview mismatch.");
        $planId = $preview['plan_id'];
        try {
          $plan = $manager->validateImportReviewPlan($planId, [$type], TRUE);
          $check($plan['apply_types'] === [$type]
            && array_keys($plan['yaml_snapshots'][$type]) === [$identity['config_key']]
            && !array_diff(array_keys($plan['active_snapshots'][$type]), [$identity['config_key']]),
            'Unexpected reviewed apply scope or fixture identity.');
          $result = $manager->applyImportReviewPlan($planId, NULL, [$type]);
          $accounting = $result['result_accounting'];
          $check(!empty($result['ok']) && empty($result['state_warning'])
            && $accounting[$counter] === 1 && $accounting['removed'] === 0
            && $accounting['applied'] === ($operation === 'skip' ? 0 : 1)
            && $accounting['remaining_difference_known'] && $accounting['remaining_difference'] === 0,
            "Reviewed $operation result mismatch: " . json_encode($accounting));
          $check($export() == $documents[$operation][$file] && $sibling() === $siblingBefore,
            'Reviewed apply changed the wrong language or failed to converge.');
          $check($operation !== 'skip' || $rows(Translation::class) === $before, 'Repeat changed stored data.');
          try {
            $manager->validateImportReviewPlan($planId);
            throw new RuntimeException('Applied plan could be reused.');
          }
          catch (RuntimeException $e) {
            $check(strpos($e->getMessage(), 'no longer available') !== FALSE, $e->getMessage());
          }
          echo "Reviewed STAGE $operation and single-use plan PASS\n";
        }
        finally {
          $manager->discardImportReviewPlan($planId);
        }
      }
      $check((int) CRM_Core_DAO::singleValueQuery('SELECT COUNT(*) FROM ' . StateStore::BASELINE_TABLE . $where, $params) === 1,
        'Reviewed apply did not record its accepted baseline.');
      $check(\Civi::settings()->get('civicfg_last_health') === $health, 'Disposable review changed site health.');
      echo "Selected scope and accepted baseline PASS\n";

      // Rebuild the private managed file via normal Export instead of using
      // only the handler's raw YAML serialization.
      $check(unlink($path), 'Cannot remove private YAML for re-export.');
      $reExport = $manager->export(FALSE, [$type]);
      $check($reExport['ok'] && empty($reExport['errors']) && empty($reExport['warnings'])
        && SimpleYaml::parseFile($path) == $documents['update'][$file]
        && glob("$root/$directory/*.yml") === [$path], 'Managed re-export mismatch.');
      $repeatExport = $manager->export(FALSE, [$type]);
      $check($repeatExport['ok'] && !$repeatExport['written'] && !$repeatExport['deleted'],
        'Repeated managed export rewrote files.');
      $diff = $manager->diff([$type]);
      $check($diff['ok'] && empty($diff['items']) && $sibling() === $siblingBefore
        && \Civi::settings()->get('civicfg_last_health') === $health,
        'Managed export and diff did not converge.');
      echo "Managed re-export, unchanged repeat and zero diff PASS\n";
      $exit = 1;
      passthru('ML001_FRESH_READ=YES ../vendor/bin/drush php:script ' . escapeshellarg(__FILE__) . ' </dev/null', $exit);
      $check($exit === 0 && is_file("$work/fresh.ok") && file_get_contents("$work/fresh.ok") === $token,
        'Fresh request verification failed.');
    }
    finally {
      foreach ($tables as $table) {
        CRM_Core_DAO::executeQuery('DELETE FROM ' . $table . $where, $params);
        $check((int) CRM_Core_DAO::singleValueQuery('SELECT COUNT(*) FROM ' . $table . $where, $params) === 0,
          'Disposable synchronization state cleanup incomplete.');
      }
      echo "Disposable synchronization state cleanup PASS\n";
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
