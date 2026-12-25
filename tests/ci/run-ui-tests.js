const fs = require('node:fs');
const path = require('node:path');
const { spawnSync } = require('node:child_process');

const root = path.resolve(__dirname, '../..');
const artifactDir = process.env.QA_ARTIFACT_DIR || path.join(root, 'tests/ci/artifacts');
const statePath = path.join(artifactDir, 'ui-fixture-state.json');
const hasFixture = process.env.CIVICFG_TARGET_ONLY !== '1' && fs.existsSync(statePath);
const hasTarget = Boolean(process.env.CIVICFG_BASE_URL);

let spec;
if (hasFixture) {
  spec = 'tests/playwright/config-manager.spec.js';
  console.log('UI QA mode: disposable fixture suite');
}
else if (hasTarget) {
  spec = 'tests/playwright/targeted-smoke.spec.js';
  console.log('UI QA mode: read-only targeted-site smoke');
}
else {
  console.error('UI QA requires either tests/ci/artifacts/ui-fixture-state.json or CIVICFG_BASE_URL.');
  process.exit(2);
}

const localPlaywright = path.join(root, 'node_modules', '.bin', process.platform === 'win32' ? 'playwright.cmd' : 'playwright');
if (!fs.existsSync(localPlaywright)) {
  console.error('Browser QA dependencies are not installed. Run `npm install` in the extension directory, then retry.');
  process.exit(2);
}
const { chromium } = require('@playwright/test');
const chromiumPath = chromium.executablePath();
if (!chromiumPath || !fs.existsSync(chromiumPath)) {
  console.error('Playwright Chromium is not installed for this environment. Run `npx playwright install chromium` in the extension directory, then retry.');
  process.exit(2);
}
const executable = localPlaywright;
const childEnv = { ...process.env };
if (!hasFixture && hasTarget) {
  const baseUrl = new URL(childEnv.CIVICFG_BASE_URL);
  const username = childEnv.CIVICRM_ADMIN_USER || 'admin';
  if (childEnv.CIVICRM_ADMIN_PASS) {
    console.log(`Drupal QA authentication: password login for ${username}.`);
  }
  else if (childEnv.CIVICFG_DRUPAL_LOGIN_URL) {
    console.log(`Drupal QA authentication: explicit one-time login URL for ${username}.`);
  }
  else if (baseUrl.hostname.endsWith('.ddev.site')) {
    console.log(`Drupal QA authentication: fresh local Drush one-time login per test for ${username} (password unchanged).`);
  }
  else {
    console.error('Targeted Drupal UI QA requires CIVICRM_ADMIN_PASS or CIVICFG_DRUPAL_LOGIN_URL for non-DDEV targets.');
    process.exit(2);
  }
}
if (!hasFixture && hasTarget && !Object.prototype.hasOwnProperty.call(childEnv, 'CIVICFG_IGNORE_HTTPS_ERRORS')) {
  // Local DDEV/Buildkit sites commonly use a developer CA that Chromium does
  // not trust inside the web container. Targeted smoke is read-only and may
  // opt into certificate tolerance without weakening disposable CI.
  childEnv.CIVICFG_IGNORE_HTTPS_ERRORS = '1';
}

const result = spawnSync(executable, ['test', spec], {
  cwd: root,
  env: childEnv,
  stdio: 'inherit',
});

if (result.error) {
  console.error(result.error.message);
  process.exit(2);
}
process.exit(result.status === null ? 2 : result.status);
