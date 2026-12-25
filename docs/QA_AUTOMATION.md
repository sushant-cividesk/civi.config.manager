# Automated QA

## Buildkit · 2026-12-25

From the extension inside DDEV run `bash tests/ci/ddev-pair-check.sh`. Each site uses Drupal initialization and permission-independent API reads. Missing or overlapping directories and unexpected database names fail the check. Test user permissions separately. Explicit DEV/STAGE npm commands force the targeted suite even when old fixture state exists. The retry fixture uses a shell function to isolate Composer. Always run the actual locked audit separately. On 2026-12-25, the pair check, fast QA (321 tests / 2326 assertions) and targeted DEV/STAGE browser smoke (3/3 each) passed.

## ML-001 source-language read regression (2026-10-20)

`test:ml001-stable-locale` exercises the built-in Afform GenericApi4CollectionHandler's real Export/Diff/preview paths using an isolated locale-aware API4 fake. It was RED before read-language selection and GREEN after. The same test asserts a genuine source-title edit stays visible and custom Generic API4 registrations retain prior behavior. `test:ml001-source-guards` proves the real-STAGE in-memory fixture requires explicit opt-in and exact DDEV webroot, restores the locale/listener, and contains no write APIs. Both are included in `qa:fast`; they cannot certify separately stored translation edits or real STAGE behavior.

## ML-001 STAGE multilingual guard (2026-10-20)

`test:ml001-stage-guards` checks the read-only multilingual Afform diagnostic
refuses unapproved execution and wrong webroots before Drupal/CiviCRM
bootstrap. A source guard verifies that the diagnostic has no write calls.
`composer qa:fast` continues running all prior tests; the deliberately red
multilingual semantic test stays in the separately invoked pending suite.
A green guard does not demonstrate locale negotiation or a translation fix:
run `tests/manual/ml001-stage-locale-probe.php` on disposable DDEV STAGE.


## 2026-10-20 — Bundle 5 operator guard and Bundle 6 profiling gates

`test:bundle5-readiness` proves the Import presentation always distinguishes permission, dependency, validation, empty scope and unreviewed-plan blockers from a valid reviewed plan. `test:bundle5-cli` stubs `cv` and proves unsupported/conflicting flags fail **before** invoking API4, while supported preview, exact reviewed apply and export still invoke the existing API contract. `test:bundle6-profile-guards` checks that the optional profiler refuses no-opt-in/wrong-webroot contexts and contains no Import/Export/write operation. All three are integrated into `qa:fast`; they do not weaken it or exempt any production source.

The initial user-run read-only STAGE benchmark passed (3 samples; 192 providers; inventory median 27.176 ms, maximum 366.372 ms; peak memory 30 MB). Any repeated STAGE latency measurement remains manual and explicitly opt-in. No automated CI may mutate CiviCRM or infer provider cache correctness from a source-only timing check. Bundle 3 actual guarded CRUD and Bundle 4 three targeted Playwright tests have already passed in the user's DDEV STAGE evidence.


## 2026-10-20 — Bundle 3/4 safe regression additions

`tests/ci/bundle3-disposable-guards.js` spawns the guarded manual script in
unapproved and wrong-webroot contexts; both must stop **before** CiviCRM
bootstrap or database writes. The actual consented DDEV STAGE run is kept
manual because it creates and cleans exact disposable provider records.

`tests/ci/bundle4-settings-mode-smoke.js` constructs a minimal DOM to prove
radio choices update the original `scope_mode` select (and vice versa),
respects disabled actions, updates selected-only controls and never starts
provider enumeration on page load. `tests/playwright/config-manager.spec.js`
contains the logged-in/browser obligations for focus, lazy counts and bulk
synchronization. `tests/playwright/targeted-smoke.spec.js` separately adds
read-only DDEV Settings acceptance checks without relying on seeded data.
These tests stay executable even though `tests/` is excluded
from production-only static/code-style scanners.


## 2026-10-20 — Current test-source QA boundary (supersedes fixture exception)

The developer explicitly requested **the entire `tests/` directory outside
production code-quality enforcement**, rather than repeatedly formatting
throwaway fixtures. `composer standards`/`phpcs.xml.dist`, Composer
PHPCompatibility checks for 7.4/8.0/8.1/8.3, PHPStan's `paths` analysis
targets, and the dedicated PHP 7.4 signature scan now cover production
sources only (`CRM`, `Civi`, `configmanager.php`, `settings`, as appropriate).
There is no longer a one-off `bundle2-write-accounting-smoke.php` exception.

**Do not disable the tests.** `qa:fast` still runs PHPUnit, dedicated Bundle
2/3 behavior regressions, security/mutation checks, source hygiene, scenario
checks and PHP syntax lint of both production and test files. PHPStan may
still *load* test bootstrap/scan helper files to resolve symbols while it
analyzes production code; loading them is not targeting `tests/` for analysis.
`test:qa-scope` enforces these boundaries to prevent accidental regression.
This policy does not certify the PHP compatibility of test scaffolding; it
keeps compatibility enforcement focused on shipped runtime code.

Latest user results: Bundle 2 guarded STAGE disposable CRUD **PASS** for
Tags, Profiles and Profile Fields, including cleanup with zero test records.
On updated commit `9f735b34`, DDEV `qa:fast` reached PHPCS after 321 PHPUnit
tests/2,326 assertions and failed solely on test-fixture style violations;
production-standard and compatibility results for this subsequent QA change
require rerunning in DDEV. The Bundle 3 read-only STAGE probe confirmed 3
ReportInstances export/validate/dry-run skips but found no ContactLayout
samples; it emitted warnings from a missing legacy report `name` key. A
warning-specific red/green regression and source fix have been prepared; the
original STAGE probe must be rerun to confirm no warnings.


## Historical: Bundle 2 PHPCompatibility fixture exception (superseded)

Exclude only `tests/ci/bundle2-write-accounting-smoke.php` from PHPCompatibility scanning because its nested anonymous-class methods trigger incorrect `$this` closure warnings. The fixture remains covered by PHP lint, normal PHPCS, PHPStan, and its 26 behavioral checks in `qa:fast`. Production code and other tests remain in compatibility scans.

## 2026-10-19 DDEV fast gate / Bundle 2 write-accounting smoke

The user confirmed `qa:fast` green on DDEV after the Composer alias patch:
319 PHPUnit tests, 2,304 assertions, mutation proofs, PHPCS, PHPStan, PHP
7.4/8.0/8.3. This is a fast-QA result, not cross-environment/real-runtime
release approval. The next narrow Bundle 2 change moves Tag/UFField
create/update counting after the API4 operation returns successfully.
`composer run test:bundle2-write-accounting` performs an in-memory
26-check red/green regression (no database boot or writes); it also runs
inside `qa:fast`. Run full DDEV QA later at the next meaningful checkpoint,
not repeatedly after every small edit. ML-001 is still P0/open.

## 2026-10-16 fast QA reference and generated-cache protection

The user-provided `a381b02` DDEV log showed 319 green PHPUnit tests,
mutation red/green proofs, PHPStan and the separate CiviCRM `standards`
check. A subsequent `composer qa:fast` exposed an undefined
`@compatibility8.0` alias. `test:composer-script-refs` now checks every
Composer script alias **before running the expensive QA suite**, including a
negative self-test to ensure missing aliases are detected. CiviCRM coding
standards are included in `qa:fast` now that the reported style cleanup is
passing. PHPCompatibility scripts target only `CRM`, `Civi`,
`configmanager.php`, `settings` and `tests`, keeping generated `.phpstan-cache`
files outside the scan; they still check source and tests at PHP 7.4, 8.0,
and 8.3. Use `composer run compatibility7.4` instead of an unrestricted
`phpcs ... .` that accidentally traverses generated caches.

This is a QA workflow correction, not a successful final DDEV run of the
modified Composer manifest; confirm `composer run qa:fast` in DDEV before
marking the maintenance change complete. Real CiviCRM release gates remain
separately deferred until feature freeze.

## R0.5 PHPStan source-contract helper registration

`ConfigManagerPerformanceTest` and `ExtensionHandlerDiscoveryTest` call
`civicfgReadContractSource()` from `tests/ci/source-contract-reader.php`.
The tests load this helper with `require_once` inside their methods, which
works in PHPUnit but does not give PHPStan a statically discoverable symbol.
`phpstan.neon.dist` now declares the helper under `parameters.scanFiles`.
Keep this registration if the source contracts are reorganized; do not add
PHPStan ignores, remove the assertions, or modify import behavior to silence
`function.notFound`. `composer analyse` remains part of `composer qa:fast`.


## R0.4 mutation and coding-standard follow-up

R0.3 DDEV PHPUnit passed (319 tests/2,304 assertions), while `qa:fast`
stopped before the provider-inventory mutation proof. Both provider-inventory
and immutable reviewed-plan mutation scripts used obsolete class paths after
the trait split. R0.4 retargets the **same** intentional mutations and adds
`test:mutation-targets` to detect source moves and prove restoration before
running PHPUnit. The original red/green assertions remain blocking.

User-supplied PHPCBF output fixed 2,079 violations; its subsequent PHPCS
report listed 309 issues. R0.4 addresses those reported property/parameter
comments and the few justified suppression cases without disabling the
CiviCRM standard, and retains three narrow, explained PHPCS exceptions for PHP 7.4-safe
parameter declarations instead of requiring PHP 8-only trailing commas. The available source-only smokes pass;
**fresh `composer qa:fast` and `composer standards` have not been executed**
with real Composer dependencies after these edits. Do not close QA-003 or
resume feature bundles on static checks alone.

Configuration Manager uses a fast GitHub Actions workflow plus a required isolated CiviCRM/browser workflow. The full workflow runs for pull requests and can also be started manually. Tagged packaging cannot start until both fast-matrix and real-runtime jobs pass.

The frozen requirement and evidence checklist is maintained in [`PROJECT_STATUS.md`](PROJECT_STATUS.md).

**Structural R0.2:** `composer qa:fast` includes `test:refactor-composition`
(72 checks) in addition to the existing 26-check boundary smoke. The static
Alpha62/63/64 and Alpha68 lifecycle contracts read the class file plus only
literal same-directory `*Trait.php` requirements, and fail when a required
source file is missing. No safety assertion has been disabled. This does not
replace the real-runtime release checks. The JS Settings
scope split is covered by `test:js-scope-composition`, checking script order,
initialization and missing-module behavior without a browser.


## Source archive permissions (QA-003)

**R0.3 DDEV follow-up:** The 2026-10-16 `qa:fast` run reached PHPUnit and
failed with 11 errors/16 failures. The missing `isIgnoredPath()` method
caused an exception cascade, while static test assertions still searched
original large files after refactoring. The hotfix repairs those without
relaxing import reviewed-plan ID rules or disabling any tests. Local focused
checks are green; **DDEV PHPUnit must be rerun before claiming QA restored**.
The separate `composer standards`/PHPCS backlog is not fixed by this hotfix.


The first `composer qa:fast` step is now `@test:source-hygiene`, which fails
if executable permission bits are missing from `bin/civicfg` or any shipped
`*.sh` file under `scripts/` or `tests/ci/`. A previous source ZIP converted
22 scripts from `0755` to `0644`, causing `composer-audit.sh: Permission denied`
(exit 126). The corrected source ZIP restores those modes. This gate detects
faulty extractions before the dependent audit/CLI checks execute.

Verify a source ZIP by inspecting stored Unix modes, extracting it with `unzip`,
and executing `bash tests/ci/source-hygiene.sh` and
`bash tests/ci/composer-audit-wrapper-test.sh`. A passing fixture test does
not substitute for the fresh full DDEV Composer run.

## Git checkout metadata and CLI availability (QA-003)

A later DDEV run reached PHPUnit with **319 tests, 2,297 assertions, one failure**
for `CliInstallerTest::testStatusReportsExtensionVendorAndGlobalAvailabilityWithoutWriting`.
`CliInstaller::status()` intentionally requires a real executable `bin/civicfg`.
The unit failure has a more specific diagnostic in the updated source and the
source-hygiene gate verifies executable permissions **before** PHPUnit. The
corrected ZIP stores executable mode `0755`, and a local direct status probe
reported the CLI available; a fresh DDEV unit run is still required.

A subsequent DDEV `qa:fast` stopped because six `.DS_Store` files were present
in the existing checkout. Those are local Finder artifacts and do not come
from the corrected source ZIP. `composer qa:fast` opts into local-worktree classification using
`CIVICFG_LOCAL_QA=1`. Direct `bash tests/ci/source-hygiene.sh` is strict
and rejects all Finder metadata. The checks distinguish two cases:

- **Git checkout or containing parent Git worktree:** only **untracked,
  Git-ignored** regular `.DS_Store` files
  are non-blocking; the script logs their count and leaves them untouched.
- **Extracted source ZIP without Git:** `.DS_Store` is a hard failure, as are
  tracked metadata files and `__MACOSX`. `scripts/build-release.sh` separately
  rejects any `.DS_Store` copied into its production staging tree.

The source ZIP is rooted at `civi.config.manager/` for safe path alignment with
`/var/www/html/ext/civi.config.manager/`. An overlay must extract into
`/var/www/html/ext`, not inside that extension directory, so the tested code
is actually replaced. A plain ZIP overlay cannot remove ignored files from
older installations; the local-QA allowance accounts for that explicitly.

`composer test:source-hygiene-behavior` uses disposable filesystem/Git fixtures
to prove all of these boundaries and the executable-mode failure. It runs in
`composer qa:fast`; it never mutates the project's real checkout. This is a
**QA classification and diagnostics improvement**, not ML-001 completion or
proof that the full DDEV/CI matrix now passes.

## Pending acceptance tests versus release QA

See [Beta2 priorities](BETA2_PRIORITIES.md) and
[ML-001 runtime evidence](ML-001-RUNTIME-EVIDENCE.md).

The default `composer qa:fast` PHPUnit run includes only the
`tests/phpunit/Unit` suite in `phpunit.xml.dist`, which also excludes
`tests/phpunit/Unit/MultilingualAfformCanonicalizationTest.php` if left by a
legacy ZIP-overlay installation. The requirement-first ML-001
reproducer is deliberately stored outside that directory at
`tests/pending/ml001/MultilingualAfformCanonicalizationTest.php` and must be
run explicitly:

```bash
composer qa:fast                  # Implemented behavior gate
composer test:ml001:pending       # Expected to fail until ML-001 is fixed
phpunit --configuration phpunit.xml.dist --list-tests  # No legacy ML-001 test in default suite
```

2026-10-08 prior DDEV/CI evidence: 321 PHPUnit tests, 2,306 assertions,
one ML-001 failure. The code/classification adjustment in this development
checkpoint still needs a fresh maintainer DDEV/CI run. A passing fast suite
**never** substitutes for real multilingual Afform proof or Beta2 clearance.


## Evidence rules for important tests

Before implementation, record the observable obligation and failure mode. Expected results must use an oracle independent of the production canonicalizer/resolver/classifier/provider under test. Prove red/green against the known defect or with a deliberate disposable mutation. Execute through the relevant public boundary and independently inspect final CiviCRM/filesystem state. Assert preservation of business records, secrets, unrelated YAML, ignored types, and unselected configuration. Stubs are supporting evidence only; every advertised provider capability needs disposable real-CiviCRM proof. Finish with the adversarial question: “How could this implementation still be broken while these tests remain green?”

Source-string contract scripts are named `lint:architecture-contracts`, and scenario-file structure validation is `lint:scenario-docs`. They do not count as behavioral or real-runtime proof.

## Fast workflow

`.github/workflows/qa-fast.yml` runs on pushes and pull requests.

Blocking checks include:

- Composer metadata validation
- PHP syntax
- developer scenario contract validation
- isolated PHPUnit unit tests on PHP 7.4, 8.1, and 8.3
- PHPStan at the current legacy-safe baseline
- PHPCompatibility enforcement against PHP 7.4
- dedicated public metadata-hook coverage
- Composer security audit

CiviCRM coding standards remain available as a manual/advisory check while the existing historical style baseline is being cleaned up. PHP 7.4 compatibility is blocking in `qa:fast`; functional work should also follow the surrounding CiviCRM/PHP conventions and pass `git diff --check`.

## Full workflow

`.github/workflows/qa-full.yml` runs automatically for pull requests to `main` with browser tests enabled. A maintainer can also trigger it manually against a selected branch/commit and pinned CiviCRM Standalone image.

The workflow:

1. Runs the fast checks.
2. Starts disposable CiviCRM/MariaDB services.
3. Installs, disables, and re-enables Configuration Manager.
4. Creates fixture data through supported APIs.
5. Runs API4, CLI, YAML, round-trip, dry-run, idempotency, Config Ignore, site-identifier, secret-redaction, Message Template, and real import-blocker preservation checks.
6. Runs the real-extension fixture suite when enabled.
7. Optionally runs JavaScript Playwright UI/UX/accessibility checks.
9. Blocks outbound application networking and real email delivery during application tests.
10. Verifies tracked extension source files did not change.
11. Uploads sanitized evidence and removes containers/volumes/fixtures after the run.

## Isolation guarantees

Full QA must never use an existing client DEV, STAGE, or PROD database.

- MariaDB uses a disposable Docker volume.
- YAML uses a run-specific temporary sync directory.
- Extension source is mounted read-only where the runner supports it.
- Application services are isolated from the public network during the test phase.
- PHP mail is blocked and the local sendmail blocker must remain empty unless a test explicitly changes that contract.
- Fixture records use generated QA prefixes and are removed after the run.
- Changed settings are backed up and restored.
- Browser screenshots/traces/logs/YAML snapshots stay under `tests/ci/artifacts`.

## Local commands

Fast checks:

```bash
composer install
composer qa:fast
```

Full isolated run without browser tests:

```bash
RUN_UI_TESTS=false tests/ci/run-standalone.sh
```

Full isolated run with browser tests:

```bash
composer qa:browser
```

The browser gate uses JavaScript Playwright + axe only. It runs against the same disposable CiviCRM runtime as the integration suite and has a pinned Docker-browser fallback when Node/npm is unavailable on the host.
## Developer-owned scenarios

Every functional change should add or update a file in `tests/scenarios`. `composer test:scenarios` requires disposable fixtures, concrete expected results, negative cases, cleanup, and explicit blocked outbound network/email boundaries.

Development scenarios must not depend on existing client records, production identifiers, real outbound services, or another test running first.


## Alpha62 large-site architecture coverage

Alpha63 keeps the alpha62 dependency-free streaming gate and adds release-specific ambiguity/queue/recovery contracts:

```bash
composer test:alpha62-contract
composer test:alpha63-contract
composer test:alpha64-contract
composer qa:stress
```

`qa:stress` runs both low-memory programs at `memory_limit=256M`: alpha62 traverses 5,000 API4 rows + 5,000 real YAML files and proves duplicate-path/exception rollback safety; alpha63 adds 10,000 disk-spooled provider rows, a persistent 5,000-document staging index, and durable recovery of a simulated hard-interrupted publication. The alpha63 scenario additionally covers deterministic monitor-only duplicate snapshots, target-ambiguity preflight blocking, per-identity delete safety, multi-unit Queue reconnect/retry rules, WordPress progress responsiveness, and repeated Export/Synchronize zero-diff behavior.

These source/stress gates complement rather than replace PHPUnit, PHPStan, PHPCompatibility, Drupal 7, WordPress, Standalone, and real contributed-extension lifecycle QA.

## Alpha59 scope UI coverage

Alpha59 adds regression coverage for lazy per-handler scope discovery, semantic picker selectors, full relative `path:` selectors, missing selected identities, mode-dependent browser controls, generated `civicrm.settings.php` examples, cheap handler capability labels, and contributed-provider compatibility notes that do not inflate YAML validation warnings. Settings page load must continue to avoid handler export/discovery work until the administrator explicitly opens a picker.

The alpha59 hotfix additionally covers picker filtering/clear behavior, the test-runtime `ts()` fallback, scope and cross-site API4/CLI commands, same-site/foreign-site manifest policy, zero/one/duplicate target identity semantics for contributed provider writes, nested provider-value preservation, backup-only import UX, and SQLTasks provider discovery/create capability in the full real fixture.

The alpha60 hotfix adds regression coverage for API3 create-spec writable-field filtering and virtual contributed-provider import isolation, including SQLTasks runtime-field cleanup and preservation of the selected subtype through UI preview/apply and service validation/apply behavior.

The alpha61 QA coverage follows the actual pinned SQLTasks 3.0.0-alpha3 runtime: native API4 `SqlTask` is preferred and verified by full real-fixture QA. The reviewed API3 `Sqltask` BAO generator/export adapter remains covered as a compatibility fallback because its `Sqltask.get` action is single-record only.

## Alpha58 scope and performance coverage

Alpha58 adds focused coverage for universal scope policy, portable selected-item mappings, explicit watch-only state, Message Template identities, operational identity metadata, API4 watch permissions, and the requirement that cached system health must not discover configuration handlers. The full isolated workflow should also exercise first-export UX, selected-scope safety, cross-environment IDs, watch scans, and repeat export/import idempotency.

## Alpha56 unit coverage

The semantic configuration engine has focused unit coverage for:

- stable/composite semantic identities and ambiguous identity safety
- deterministic type-preserving SHA-256 fingerprints
- associative-key normalization and line-ending normalization
- ordered versus explicitly unordered lists
- exact/path-aware runtime/sensitive field exclusion
- operational metadata exclusion from content hashes
- semantic filename-renames versus machine-identity changes
- conservative possible-rename detection
- baseline-aware drift states and three-way conflict analysis
- confirmed-identity baseline continuity
- metadata-provider create/update/delete capability gating
- semantic API4 reference export/import and dependency metadata
- generic contributed-extension strong versus weak identity handling
- one-extension/one-vendor/one-global CLI lifecycle
- Composer and non-Composer CLI layouts
- global launcher ownership, multi-project registry behavior, safe uninstall, and legacy managed-alias cleanup

## Real contributed-extension compatibility matrix

The regular Buildkit DEV/STAGE fixture set is deliberately much broader than the small default Standalone CI fixture subset.

For each installed extension/provider, the compatibility report uses one of these outcomes:

Each discovered provider also reports `identity_safety` as `SAFE`, `UNSAFE`, `UNVERIFIED`, or `ERROR`. Empty providers stay `UNVERIFIED` until a representative record proves identity uniqueness; provider read/hydration failures are `ERROR` and fail release-quality QA rather than being treated as an empty provider.

- `FULL` - portable configuration is discovered with safe import capability.
- `PARTIAL` - some portable configuration is supported while some provider surfaces are not.
- `NO_PORTABLE_CONFIG` - the extension is installed but exposes no meaningful portable configuration; this is valid and is not a failure.
- `UNSUPPORTED` - portable configuration appears to exist but Configuration Manager cannot manage it safely yet.
- `ERROR` - discovery/export/import/test execution itself failed.

The full Buildkit matrix currently exercises the regular test environment containing the requested extension set plus required fixture dependencies. Drupal-incompatible fixtures such as Standalone-only `switchuser` are reported as N/A by the environment installer rather than forced into an invalid CMS.

The compatibility test flow is:

```text
installed/enabled
  -> discover settings/API4/API3/hooks
  -> classify provider coverage
  -> create safe representative fixture where possible
  -> export
  -> validate
  -> assert no local IDs/runtime/secrets leak
  -> change active configuration
  -> verify structured diff
  -> import preview
  -> import apply
  -> re-export
  -> canonical/idempotency comparison
```

The production engine must remain generic. A fixture such as SQL Tasks may expose a missing generic behavior, but production code should not gain an extension-name branch merely to satisfy the fixture. Provider-specific metadata/hooks are appropriate only when the provider's semantics genuinely cannot be inferred safely.

## Standalone CI fixture subset versus Buildkit full matrix

`tests/ci/run-standalone.sh` keeps a small default real-extension subset so the isolated GitHub workflow remains practical. Its default `CIVICFG_QA_FIXTURE_EXTENSION_KEYS` is:

```text
uk.co.vedaconsulting.mosaico
de.systopia.sqltasks
org.civicrm.contactlayout
org.civicoop.civirules
```

`FullRealFixtures.php` can accept a broader `CIVICFG_QA_FIXTURE_EXTENSION_KEYS` value. In the dedicated Buildkit DEV/STAGE environment, run it against the full installed matrix rather than treating the four-extension CI default as the compatibility target.

Keep missing required fixtures fatal for release-quality runs. Allow missing fixtures only when diagnosing package/network setup outside the application test itself.

## Cross-environment acceptance

The strongest Point #2 acceptance test is DEV -> STAGE:

```text
DEV representative config
  -> export YAML
  -> move the same YAML to STAGE
  -> validate/import on STAGE
  -> re-export on STAGE
  -> canonical compare
```

The purpose is to prove that semantic keys/references survive different local database IDs. Infrastructure scheduling/promotion automation is intentionally outside this extension-level QA contract.

## Release-quality acceptance

Before promoting a development alpha to a public beta, require:

- fast QA green
- full isolated CiviCRM QA green
- state tables install/upgrade/uninstall cleanly
- rebuildable object state can be cleared and regenerated
- stable identities match across environments with different database IDs
- canonical fingerprints are deterministic and versioned
- secrets/runtime fields do not create false drift
- semantic references resolve to target-local IDs
- weak identities cannot perform unsafe writes
- possible renames block real import until reviewed/aligned
- three-way conflict cases distinguish overlapping from non-overlapping changes
- CLI works in Composer and non-Composer layouts without wrapper sprawl
- multi-project uninstall never removes another project's shared global CLI
- contrib compatibility results are explicit rather than silently skipped

## Alpha61 local and UI QA

Run the isolated stack locally without CiviCRM Buildkit:

```bash
composer qa:full
```

Run the same isolated stack with Playwright and review screenshots:

```bash
composer qa:full-ui
```

The browser suite writes screenshots and failure artifacts under `tests/ci/artifacts`, including `sync-setup-required.png` to verify that a fresh all-Ignore scope is not mislabeled **In Sync**. Real contributed-extension fixtures are pinned to tested refs by default; override the corresponding `*_REF` environment variable only for deliberate compatibility testing.
Run these commands from the host repository checkout where Docker Compose is available. The scripts intentionally stop before fetching fixtures when Docker is unavailable (for example inside a normal `ddev ssh` shell), and `tests/ci/artifacts/` is disposable/ignored by Git.
Standalone QA no longer runs Mailpit. The application network is internal-only, direct public TCP egress is verified as blocked, and PHP mail attempts are intercepted by the local sendmail blocker. A separate DDEV/Mailpit service on `127.0.0.1:8025` therefore cannot affect the suite. When `composer qa:full-ui` is run on a host without Node/npm, the UI stage uses the pinned `mcr.microsoft.com/playwright:v1.61.1-noble` image instead; GitHub Actions continues to use the workflow's Node/Playwright installation.

The alpha61 SQLTasks follow-up regression also verifies that directory-style API3 action files (`Entity/Create.php`, provider delete aliases such as `Entity/Deletetask.php`) are sufficient for capability discovery when runtime `getactions` introspection is unreliable. SQLTasks now has a reviewed declarative provider definition that does not load the BAO during discovery; the BAO adapter is loaded from the provider base path only when rows are read.


### Alpha67.4.2 targeted DEV mode

`npm run test:ui` now detects its context. With the disposable QA fixture state present it runs the full seeded browser suite. Without that fixture, an explicit `CIVICFG_BASE_URL` runs a read-only targeted smoke instead. Targeted mode does not execute fixture-dependent import/watch/cross-site mutations.

### Alpha68 DDEV browser proof

Run DDEV browser QA from the host checkout, not from an interactive web-container shell. The wrappers install/verify Playwright prerequisites in the current DDEV container first, which keeps browser QA working after DDEV container recreation.

Read-only targeted smoke:

```bash
CIVICFG_BASE_URL="https://dcivi-dev.civicrm.ddev.site" \
CIVICRM_ADMIN_USER="admin" \
CIVICRM_ADMIN_PASS="admin" \
./tests/ci/run-ddev-targeted-ui.sh
```

For deterministic A68-09 Import state transitions:

```bash
CIVICFG_BASE_URL="https://dcivi-dev.civicrm.ddev.site" \
CIVICRM_ADMIN_USER="admin" \
CIVICRM_ADMIN_PASS="admin" \
./tests/ci/run-ddev-stateful-ui.sh
```

The stateful wrapper refuses non-`.ddev.site` targets and refuses to overwrite an existing `ui-fixture-state.json`. It locates the active `civicrm.settings.php`, passes it explicitly to `cv scr`, seeds disposable Option Group, Relationship Type, Saved Config, and missing-dependency fixture state, runs the full Playwright suite, then restores backed-up Configuration Manager settings and removes the disposable CiviCRM records and sync directory even when the browser run fails. Do not use this stateful wrapper against STAGE or PROD.

