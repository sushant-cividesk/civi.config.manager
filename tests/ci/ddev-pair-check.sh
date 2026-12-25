#!/usr/bin/env bash
# Run inside Buildkit. Read both sites even if the first bootstrap fails.
set -eu
failed=0
for site in dev stage; do
  echo "Checking dcivi-$site"
  if output=$(
    cd "/var/www/html/build/dcivi-$site/web" || exit 1
    ../vendor/bin/drush php:eval '
      \Drupal::service("civicrm")->initialize();
      $db = CRM_Core_DAO::singleValueQuery("SELECT DATABASE()");
      $status = \Civi\Api4\ConfigManager::status(FALSE)->execute()->first();
      $types = \Civi\Api4\ConfigManager::listTypes(FALSE)->execute()->first();
      if (empty($status["ok"]) || empty($types["types"])) {
        throw new RuntimeException("Configuration Manager API unavailable");
      }
      printf("CiviCRM %s, locale %s, %d types, %d saved files\n",
        CRM_Utils_System::version(), Civi::settings()->get("lcMessages"),
        count($types["types"]), $status["saved_config_count"]);
      echo "DB=" . $db . PHP_EOL;
      echo "DIR=" . realpath($status["sync_dir"]) . PHP_EOL;
    ' </dev/null
  ); then
    echo "$output"
    db=$(sed -n 's/^DB=//p' <<< "$output")
    dir=$(sed -n 's/^DIR=//p' <<< "$output")
    if [[ ! $db =~ ^dcivi${site}civi_[a-zA-Z0-9]+$ || ! -d "$dir" ]]; then
      echo "Unexpected database or missing Saved Config directory" >&2
      failed=1
    elif [[ $site == dev ]]; then
      source_dir=$dir
    elif [[ -n ${source_dir:-} && ( "$dir/" == "$source_dir/"* || "$source_dir/" == "$dir/"* || "$dir" -ef "$source_dir" ) ]]; then
      echo "Overlapping Saved Config directories" >&2
      failed=1
    fi
  else
    echo "$output"
    echo "dcivi-$site bootstrap or API failed" >&2
    failed=1
  fi
done
if (( failed )); then exit 1; fi
echo "Database names and Saved Config directories are distinct."
