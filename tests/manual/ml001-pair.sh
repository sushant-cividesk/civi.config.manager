#!/usr/bin/env bash
# Run inside the DDEV web container. Never use the site's sync directory.
set -euo pipefail
[[ ${ML001_PAIR:-} == YES_DEV_STAGE_ONLY ]] || { echo "Missing ML001_PAIR opt-in" >&2; exit 1; }
umask 077
work=$(mktemp -d /tmp/ml001.XXXXXXXXXX)
trap 'rm -rf -- "$work"' EXIT
export ML001_WORK="$work"
export ML001_TOKEN
ML001_TOKEN=$(php -r 'echo bin2hex(random_bytes(16));')
for site in dev stage; do
  cd "/var/www/html/build/dcivi-$site/web"
  ML001_SITE="$site" ../vendor/bin/drush php:script \
    /var/www/html/ext/civi.config.manager/tests/manual/ml001-pair.php </dev/null
  test -f "$work/$site.ok"
done
echo "ML-001 DEV to STAGE handler round trip PASS"
