# Configuration Manager for CiviCRM

## FormBuilder Translations (experimental)

Choose **FormBuilder Translations (shared strings)** separately in Settings. It starts in Ignore, including on legacy sites. Each active Afform string and locale gets one YAML file under `formbuilder/translations/`. A shared translation can affect multiple forms. Review the full source and language before applying. Import requires a matching registered source on the target. Deploy and register missing form sources first, then preview again. Missing YAML never deletes a translation. See [ML-001](docs/ML-001-RUNTIME-EVIDENCE.md) for validation limits.

**ML-001 source-locale stability (2026-10-20, STAGE source check passed, translation edits pending):** The built-in FormBuilder Afform handler now requests `en_US` explicitly on API4 read actions, avoiding locale-only false drift without removing title/layout or changing the Canonicalizer/YAML format. Source-title edits remain detectable in the local behavioral regression. This does **not** synchronize independently stored French `Translation`/`TranslationSource` edits; run the guarded `tests/manual/ml001-stage-source-locale-smoke.php` and finish translated-edit/cross-site proof before declaring ML-001 complete. See `docs/ML-001-RUNTIME-EVIDENCE.md`.



**Beta 2 checkpoint (2026-12-25):** DEV/STAGE separation, fast QA and all six targeted browser tests passed. Multilingual synchronization, cross-site portability, the dependency advisory and release CI remain open.

**ML-001 STAGE diagnostic (2026-10-20):** The latest local DDEV `qa:fast` passed
after the Bundle 5 PHPCS hotfix (`2a24ce3`). Multilingual Afform false drift
remains open: the new in-memory, read-only stage probe records real Afform API4
locale differences and source-file provenance without creating permanent data.
Run it as documented in `docs/ML-001-RUNTIME-EVIDENCE.md` before considering
any Afform canonicalizer or Import changes. No multilingual fix is claimed.


Configuration Manager brings a Git-friendly configuration workflow to CiviCRM. It exports supported configuration to YAML, compares YAML with the active database, validates changes, and safely imports supported configuration between environments.

**Extension key:** `civi.config.manager`
**Admin path:** `civicrm/admin/config-manager`
**CLI:** `civicfg`
**Format:** YAML
**Version:** see `info.xml`

**Beta2 checkpoint (2026-10-08):** the current development line remains
`0.1.0-alpha68.6.1-core`; the main Import safety features are implemented,
but multilingual false drift (ML-001), browser/runtime validation, provider
proof, and release/upgrade checks remain open. The default PHPUnit suite
excludes an intentionally red, explicitly runnable ML-001 reproduction; see
[user-confirmed Beta2 priorities](docs/BETA2_PRIORITIES.md) and
[ML-001 runtime evidence](docs/ML-001-RUNTIME-EVIDENCE.md).

**Bundle 1 status (2026-10-16):** A67-07 synchronization health reporting now
separates verified In Sync, no accepted baseline, incomplete provider scans,
and partial/scope-only scans. The focused `composer test:sync-state-health` smoke
passes without CiviCRM; actual runtime behavior still requires a DEV check.
ML-001 multilingual Afform drift is **still open**: comparing localized strings
without authoritative translation identity would hide genuine changes. See the
[development bundles](docs/BETA2_DEVELOPMENT_BATCHES.md).

**R0.4 QA and coding-standard maintenance (2026-10-16):** The committed
R0.3 source (`85049f9`) passed the DDEV unit suite (319 tests/2,304 assertions)
but stopped at a mutation harness that still targeted a pre-split class.
Both stale mutation targets have been corrected, with an early restoration
smoke. The user's post-PHPCBF report identified 309 remaining PHPCS
findings; this source update addresses those findings at their original
sites. Three PHP-8-only function-declaration trailing commas from the
formatter were removed to preserve PHP 7.4 support, and a guard prevents
recurrence. The full mutation red/green suite and fresh PHPCS output still
require DDEV verification before the regression gate can be signed off.
See [Testing](docs/TESTING.md).

**R0.3 regression hotfix (2026-10-16):** After the R0.2 decomposition, the
full DDEV PHPUnit run reported 11 errors and 16 failures. An omitted internal
`isIgnoredPath()` bridge caused scope, export, import-preview and file-transfer
exceptions; some PHPUnit contracts still read the pre-split files. The hotfix
restores the bridge without changing Config Ignore rules or reviewed-plan
validation, updates those contracts to read actual split code, and adds a
review-plan/ignored-path smoke. Focused PHP and Node checks pass locally;
**DDEV subsequently confirmed 319 PHPUnit tests passed**, but the separate
mutation target prevented `qa:fast` from completing. The R0.4 maintenance
above addresses that follow-up.
See [Testing](docs/TESTING.md) and [Project Status](docs/PROJECT_STATUS.md).



**Structural R0.2 checkpoint (2026-10-16):** The six largest production
classes have been divided into focused named concerns while keeping the
existing PHP entry points and method bodies unchanged. `ConfigManager.php` is
now 114 lines and `ExtensionHandler.php` is 72 lines; the largest production
PHP file is 608 lines. The concerns retain shared state intentionally, so
this layout refactor is not an ML-001 fix or full runtime validation. See
[code structure](docs/CODE_STRUCTURE.md) and [Beta2 development bundles](docs/BETA2_DEVELOPMENT_BATCHES.md).
Run `composer test:refactor-boundaries` and `composer test:refactor-composition`
for fast PHP-only checks. Mandatory Beta2 release gates remain intact. The 1,247-line
browser script was also split into the main UI (729 lines) and Settings/scope
picker (531 lines), with no frontend build tooling. Use
`composer test:js-scope-composition` for the basic Node behavior smoke.

**Source archive note:** Developer source ZIPs must preserve executable modes
for `bin/civicfg`, `scripts/*.sh`, and `tests/ci/*.sh`. On Linux/macOS use a
mode-preserving unzip command. The first `composer qa:fast` gate checks these
permissions and reports packaging errors before running dependent shell tests.
An extracted source archive is not an installable production release.
The maintained development source ZIP has a top-level `civi.config.manager/`
directory so that `unzip -o <source-zip> -d /var/www/html/ext` updates the
existing DDEV extension at `/var/www/html/ext/civi.config.manager/` (review
local changes first). Do not extract it *inside* the extension directory,
which would create an unused nested copy.

For an existing **Git checkout** (including an extension within a parent Git
worktree), `composer qa:fast` does not fail merely because
macOS Finder generated untracked `.DS_Store` files that Git explicitly ignores.
It does **not** delete them. Direct `bash tests/ci/source-hygiene.sh` is
still strict; the local-QA allowance is opt-in via `CIVICFG_LOCAL_QA=1` from
Composer. Tracked metadata, `__MACOSX`, other prohibited artifacts, and
missing executable modes still fail. In a source ZIP without Git
metadata, all `.DS_Store` files are rejected; the production release builder
also rejects them. The behavior is verified by
`composer test:source-hygiene-behavior`. An earlier CLI availability unit failure
is diagnosed by checking that `bin/civicfg` exists and is executable; do not
change `CliInstaller` to report an unusable command as available.

## What it does

Configuration Manager is designed for controlled DEV -> STAGE -> PROD configuration promotion.

- Export supported CiviCRM configuration to portable YAML.
- Review and commit YAML in Git.
- Compare active CiviCRM with the YAML baseline.
- Preview imports before any write occurs.
- Create, update, and delete only where the handler/provider is proven safe.
- Track accepted baselines and distinguish active drift from YAML changes.
- Monitor configuration without necessarily managing it.
- Expose the same behavior through the admin UI, API4, and `civicfg` CLI.

YAML is the deployable source of truth for managed configuration. Local state tables contain only rebuildable operational metadata and accepted comparison baselines.

## Safety model

The extension is intentionally conservative.

- Fresh installs begin with configuration types set to **Ignore** until an administrator chooses what to manage or monitor.
- A true uninstall/reinstall clears Configuration Manager scope/dependency caches, watch/health history, and stale Last Export/Last Import browser state; disable/enable and normal upgrades preserve configured state. Filesystem location, site identity, ignore rules, allowlists, cross-site policy, and `civicrm.settings.php` overrides are not reset by this lifecycle cleanup.
- Import always performs a complete non-writing preflight first. A green preview creates a private reviewed plan, and apply requires that exact plan ID.
- Dependency blockers are grouped into complete components. A component may be excluded only when the remaining scope is proven closed; exclusion always builds a brand-new preview and never mutates an approved plan.
- Site identity, dependencies, possible renames, provider capabilities, unsafe identities, Saved Config content, Current CiviCRM state, scope, and implementation fingerprints are checked before writes.
- Weak or ambiguous identities remain export/compare or monitor-only.
- Create/update completes before delete-missing begins.
- A create/update failure prevents the delete phase from starting.
- Cross-site import is disabled by default and should be enabled only for a reviewed migration.
- Missing or unreadable providers fail closed; they are never treated as an authoritative empty configuration set.

The protected release is `v1.0.0-beta1`; current work continues on numbered development alphas until Beta2 gates pass. See the [project status and master checklist](docs/PROJECT_STATUS.md), [Architecture](docs/ARCHITECTURE.md), and [Testing](docs/TESTING.md).

## Large-site execution

Alpha63 keeps the bounded-memory streaming model introduced in alpha62 and makes the web execution model genuinely multi-unit. High-volume CiviRules and discovered extension providers are scanned once into a private disk spool while compact identity multiplicities are calculated, then temporary YAML is built from that spool. Staging also records compact identity/hash/name/dependency metadata so finalization does not repeatedly parse thousands of YAML documents merely to rebuild indexes.

A web Export is a durable plan: prepare private workspace -> scan/stage handler or provider units -> finalize compact metadata -> re-scan active CiviCRM immediately before publication -> publish the verified snapshot with `manifest.yml` last -> record baselines -> complete. A durable publication journal can restore the previous coherent YAML tree if a PHP worker dies after live filesystem mutation begins. Import similarly uses reviewed plan -> full preflight -> create/update units -> delete-missing units -> baseline -> complete. The reviewed plan is reusable across refresh/reconnect only while its Saved Config, Current CiviCRM, scope, provider, site, and implementation fingerprints remain unchanged; no delete unit can run if preflight or any create/update unit fails.

The extension does **not** raise PHP `memory_limit`. `composer qa:stress` runs both the alpha62 API/YAML iterator stress and alpha63 disk-spool/persistent-workspace recovery stress under a 256 MB ceiling. Providers which cannot be read safely fail closed instead of being silently truncated.

### Ambiguous identities

A duplicate or otherwise unproven source identity is preserved as a **monitor-only snapshot**. Each occurrence receives a deterministic fingerprint/occurrence filename, remains visible to Export/Synchronize, and has automatic create/update/delete disabled. Intentional monitor-only YAML does not block unrelated safe imports. This is different from a source YAML item which was proven portable but matches multiple rows on the target: that is a blocking preflight conflict and causes zero writes. Delete-missing safety is evaluated per identity, so one ambiguous row cannot authorize deletion and also does not disable safe cleanup for unrelated unique rows. Local database IDs are never portable identity.

### Web progress

CiviCRM SQL Queue stores one durable task at a time rather than one giant Export/Import request. The browser advances at most one queue item per request and polls persisted status. WordPress/PHP session locks are released before worker advancement so status polls remain responsive. Client-facing progress uses simple labels such as `Checking Contact Types`, parts, and items checked/done. It reports a percentage only when the total is genuinely known and does not invent an ETA. Browser refresh reconnects to the saved job; the UI does not claim that closing the browser creates an independent background worker.

Retry-safe read/stage/baseline units may be replayed after an interrupted worker. Indeterminate live-mutating units are blocked rather than blindly replayed. CLI operations continue to use the same ConfigManager safety/service layer synchronously and respect an active persistent job lock for the same sync root.

## Supported configuration

Built-in handlers cover the core configuration used by most CiviCRM deployments, including:

- Extensions and safely discovered extension-owned configuration
- Option Groups and Values
- Contact, Relationship, and Location Types
- Tags, including portable parent-tag references
- Profiles / UF Groups and Profile Fields
- Financial Types and Payment Processors
- Custom Groups and Fields
- CiviCRM Settings through an explicit allowlist
- Message Templates
- Dedupe Rules
- Scheduled Jobs
- SearchKit Saved Searches and Displays
- FormBuilder Afforms
- Contact Layouts when the Contact Layout Editor provider is available; known nested local references are translated semantically
- Traditional CiviReport instances using `report_id + name` identity, with a guarded `report_id + title` fallback for legacy unnamed instances
- Site Tokens
- CiviRules configuration where portable identity is proven

Capability is evaluated at runtime. A readable provider is not automatically considered write-safe. The early coverage-expansion work landed in alpha67.7 and remains present in alpha68; it adds Tags, Profiles/Profile Fields, Contact Layouts, and Report Instances with reviewed create/update behavior only; delete-missing remains disabled until the future Alpha69 runtime-evidence gate is satisfied.

## Config Ignore

Configuration Manager uses one **Config Ignore** rule list for both whole YAML files and individual values:

```text
path/to/file.yml
path/to/file.yml:dot.path
```

The first form ignores the whole file. The second keeps the file managed and ignores only the named value. Wildcards are supported in the YAML path portion.

Five safety/runtime rules are built in and always active:

```text
extensions/civi.config.manager.yml
extensions/*/api3/Job/*.yml:item.last_run
extensions/*/api3/Job/*.yml:item.last_run_end
scheduled-jobs/*.yml:item.scheduled_run_date
site-tokens/*.yml:item.modified_date
```

The self-extension YAML is excluded to prevent Configuration Manager from changing its own extension state during an import. The four field-level rules remove proven runtime timestamps without hiding the rest of those configuration objects.

Administrators can add project-specific whole-file or field-level rules in the same Settings control. Older `civicfg_ignore_values` data is still read for compatibility and is migrated into the unified Config Ignore setting the next time Settings is saved.

Do not use broad timestamp wildcards. Fields such as `created_date`, `modified_date`, or environment settings may be meaningful for other entity types and should be ignored only when the handler or project explicitly proves they are non-portable.

## Installation

Install the extension in a normal CiviCRM extension directory and enable it through CiviCRM.

**Official release ZIPs are runtime-complete.** They must contain `vendor/autoload.php` and the locked Symfony YAML runtime, so a site administrator must not need to run Composer after installing a release ZIP. Maintainers build that artifact with:

```bash
composer package:release
```

A Git/source checkout is developer source rather than the installable release artifact. For a source checkout without `vendor/`, either run:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
```

or use a host with a complete PHP ext-yaml runtime (`yaml_parse_file()` **and** `yaml_emit()`). Configuration Manager deliberately has no hand-written YAML serializer: if neither Symfony YAML nor complete ext-yaml is available, Export fails closed before writing YAML.

Relative `civicfg_sync_dir` values are resolved from CiviCRM's active CMS root (Drupal, WordPress, or Standalone), not from the location of `civicrm.settings.php`. This keeps the UI and `civicfg` CLI on the same YAML tree.

Then enable the extension and open:

```text
/civicrm/admin/config-manager
```

The extension supports PHP 7.4+ and is intended for CiviCRM 5.x and 6.x. Optional providers are detected at runtime.

## Quick start

The Settings scope browser is designed to stay responsive as provider support grows. It renders the saved scope and runtime capability first, then loads metadata-only provider ownership/safety details asynchronously. Use the search box or group filter to focus on Core, Contributed, Custom, Backup / monitor-only, or Unavailable providers. Item inventories remain lazy and are fetched only when **Choose items** is opened.

1. Open **Configuration Manager -> Settings**.
2. Choose the configuration types to manage or monitor.
3. Run **Export** to create the initial YAML baseline.
4. Commit the YAML directory to Git.
5. Deploy the YAML to the target environment.
6. Run **Validate** and **Import Preview**.
7. Review every blocker, warning, create, update, and delete.
8. Apply only after the preflight is clean.

For normal environment promotion, keep the same site identifier across the environment family. Cross-site import should remain disabled.

## Configuration scope

Each configuration type can be assigned one of four policies:

- **Manage everything** - export, diff, validate, and import all supported items.
- **Manage selected items** - manage only explicitly selected semantic items.
- **Monitor only** - detect drift without writing YAML or importing changes.

Last Export uses **Review only** for a different condition: objects that were exported for comparison but whose portable identity is not proven safe enough for automatic create/update/remove. These are not user-selected Monitor only scope entries; expand the Last Export review details to see the affected Saved Config paths.
- **Ignore** - exclude the type from management and monitoring.

Scope changes do not take effect until settings are saved.

## CLI

The authoritative CLI implementation is `bin/civicfg`. On enable, Configuration Manager attempts to expose `civicfg` through a project Composer launcher and a safe shared launcher in an existing or creatable `PATH` bin directory.

Typical commands:

```bash
civicfg status --json
civicfg export --write
civicfg diff
civicfg validate
civicfg import --dry-run
civicfg import --dry-run --exclude-component <component_id> --json
```

The CLI delegates to the same API/service layer as the UI. See [CLI documentation](docs/CLI.md) for installation, global launcher behavior, permissions, and all commands.

## Repository layout

```text
Civi/Api4/                         API4 facade/actions
Civi/ConfigManager/Handler/       configuration handlers
Civi/ConfigManager/Service/       orchestration, identity, state, CLI lifecycle
Civi/ConfigManager/Storage/       YAML storage
Civi/ConfigManager/UI/            admin UI support
bin/civicfg                        CLI entry point
settings/                          CiviCRM settings metadata
templates/                         Smarty templates
tests/                             unit, scenario, integration, and CI QA
docs/                              architecture and operator/developer documentation
```

## Development and QA

**Current 2026-10-20 status:** User-run guarded DDEV STAGE Bundle 3 Contact Layout/Report CRUD + cleanup passed; Bundle 4 targeted browser checks passed 3/3 after cache rebuild. Bundle 5 adds Import readiness guidance and explicit CLI preview/apply flag protection. Bundle 6 adds a STAGE-only read-only metadata timing tool, **not a cache** or a claim of performance improvement. DDEV `qa:fast` passed tests and analysis but stopped on missing PHPDoc parameter annotations in the new Import-readiness method; the follow-up fixes that documentation and requires a fresh DDEV PHPCS/full QA run. The STAGE profiler captured 192 providers, 27.176 ms median inventory time (three samples); no cache was introduced. See `docs/TESTING.md` for exact steps. ML-001 and mandatory Beta2 gates remain open.


**Bundle 3/4 continued work (October 20):** Guarded disposable STAGE provider
CRUD certification and progressive Settings mode cards/on-demand counts/picker
focus safeguards are prepared in this source. This is not a Beta2 release or
runtime certification; see `docs/TESTING.md` for the opt-in STAGE command and
acceptance checks. Previously passing DDEV QA predates these new changes.

Fast verification:

`composer qa:fast` includes Composer alias validation, CiviCRM coding
standards, PHPStan, and PHP 7.4/8.0/8.3 compatibility checks scoped to
production extension code. The entire `tests/` tree is excluded from PHPCS,
PHPCompatibility, PHPStan analysis targets and the production-only PHP 7.4
signature scan. **Tests are still executed** by PHPUnit, regression and mutation
checks, and all testing PHP still receives syntax lint and source-hygiene
checks. Run the defined Composer commands, not unrestricted `phpcs .` scans.

```bash
composer validate --strict
composer qa:fast
composer test:bundle2-write-accounting
composer test:hook
composer test:cli
```

Full isolated CiviCRM QA requires Docker and must be run from a **host repository checkout**, not from inside `ddev ssh`:

```bash
composer qa:full
```

Browser/UI QA:

```bash
composer qa:full-ui
```

The browser gate uses one browser stack: JavaScript Playwright + axe against the same disposable CiviCRM runtime used by the real integration suite. This keeps local and GitHub browser evidence aligned without a second Composer project or browser dependency graph.

Run `composer qa:browser` from a Docker-capable host checkout. For the local Drupal Buildkit/DDEV sites, install the browser once in the extension checkout and run the read-only smoke directly. When run inside `ddev ssh`, `.ddev.site` targets prefer a local Drush one-time login URL for the selected Drupal user; this does not change the account password. The browser still proves the Drupal session before checking Configuration Manager access.

```bash
npm install
npx playwright install chromium
npm run test:ui:harness

npm run test:ui:dev
npm run test:ui:stage
```

The quick commands target `https://dcivi-dev.civicrm.ddev.site` and `https://dcivi-stage.civicrm.ddev.site` respectively and default to Drupal user `admin`. Override the user with `CIVICRM_ADMIN_USER`. If Buildkit root discovery is unavailable, set `CIVICFG_DRUPAL_ROOT` to the target Drupal web root. For non-local targets, normal `/user/login` form authentication remains available through `CIVICRM_ADMIN_PASS`. A login failure and an authenticated-but-forbidden Configuration Manager user are reported as separate failures.

No browser-specific commands are part of the production `civicfg` CLI.

Do not publish a release solely because unit tests pass. The full isolated integration suite and a reviewed real migration dry-run are release gates for destructive import behavior.

## Documentation

- [Architecture](docs/ARCHITECTURE.md) - system design and safety boundaries
- [CLI](docs/CLI.md) - command usage and launcher lifecycle
- [Testing](docs/TESTING.md) - test strategy and release verification
- [QA Automation](docs/QA_AUTOMATION.md) - isolated CI architecture
- [Permissions](docs/PERMISSIONS.md) - CiviCRM permission model
- [Extension Hooks](docs/EXTENSION_HOOKS.md) - custom provider/handler integration
- [Release and Upgrade Policy](docs/RELEASE_AND_UPGRADE_POLICY.md) - compatibility and release rules
- [Detailed Reference](docs/DETAILED_REFERENCE.md) - extended behavior and maintainer notes moved out of this landing page
- [Changelog](CHANGELOG.md) - release-by-release history
- [Beta2 Priorities](docs/BETA2_PRIORITIES.md) - user-confirmed 2026-10-08 order, mandatory release gates, and documentation policy

## License

AGPL-3.0-or-later. See `info.xml` for package metadata.


### Alpha67.4.2 targeted DEV mode

`npm run test:ui` now detects its context. With the disposable QA fixture state present it runs the full seeded browser suite. Without that fixture, an explicit `CIVICFG_BASE_URL` runs a read-only targeted smoke instead. Targeted mode does not execute fixture-dependent import/watch/cross-site mutations.
