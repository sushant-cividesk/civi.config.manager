# Changelog

## Unreleased — ML-001

Added opt-in export, diff, validation and create/update support for active shared Afform translations. Existing form definition YAML stays unchanged.

## Unreleased · Beta 2 stabilization

Correct misleading provider-picker feedback for non-template configuration types. Distinguish missing selections, identify the search control for assistive technology and explain that Settings must be saved to persist selections. Preserve workflow-template recommendations and server-side scope behavior.

Add a read-only Buildkit site comparison, isolate simulated Composer audit responses and protect targeted browser runs from stale fixture state. Bound optional login diagnostics and omit one-time URL paths. Recorded DDEV environment validation, 321 passing PHPUnit tests and six passing targeted browser tests.

## 2026-10-20 — PHP 7.4/8.1 fast-QA fixture hotfix (unreleased)

- Fix the Bundle 2 Profile group-type smoke fixture: `class_alias(stdClass::class, ...)` depended on PHP 8.3+ support for aliasing internal classes. In the reported GitHub Actions run, PHP 7.4 warned and failed the fixture's comparison assertion, and PHP 8.1 threw `ValueError`; PHP 8.3 passed.
- Alias an explicitly user-defined, no-op fixture class instead. Assert that the aliased API4 availability placeholder is user-defined so this regression is detectable on PHP 8.3+ as well. The six original comparison/write-accounting assertions are preserved; no production provider, Import code, configuration, or data changes.
- Local isolated smoke: **7 checks passed** using available PHP 8.4. The GitHub Actions 7.4/8.1/8.3 matrix must rerun before claiming CI recovered.

## 2026-10-20 — ML-001 source-locale read stabilization (STAGE verification pending)

- STAGE read-only API4 probe reproduced locale-dependent output: 77 of 139 Afforms varied between `en_US` and `fr_FR`, one layout varied, and an in-memory hook-generated `Save` title translated to `Enregistrer` with unchanged layout. `is_multilingual=false` means legacy multilingual DB fields are not enabled, although API4 locale negotiation succeeded.
- Pin the built-in FormBuilder Afform API4 **read** actions (`get` pagination and lookup) to the gettext source locale `en_US`, so ambient user/CLI locale alone does not alter export YAML, Synchronize fingerprints, or dry-run Import matching. Leave other API4 types, all writes, the generic Canonicalizer and YAML format unchanged; fail closed if `setLanguage()` is not supported.
- Add a red-before/green-after handler regression proving stable export/diff/preview and detection of a genuine source-text change, plus an opt-in, read-only STAGE proof with process-only hook fixture and restored locale.
- **Partial ML-001 fix, not Beta2 certification:** separately stored `Translation`/`TranslationSource` edits are not exported by this Afform handler. Old locale-specific YAML requires reviewed migration. Real STAGE read/preview and source/translation-edit validation remain release requirements. No writes or deployment performed.



## 2026-10-20 — ML-001 guarded multilingual STAGE diagnosis (unreleased)

- Record the developer's confirmed full DDEV `qa:fast` PASS on Bundle 5/6
  commit `2a24ce3` after the PHPCS hotfix.
- Add a strictly read-only, opt-in STAGE locale probe using a process-local
  `civi.afform.get` synthetic form (real `ts()` translation) and hashed
  comparison of existing FormBuilder Afform outputs/source files. Add
  no-opt-in, wrong-root and no-write regression guards to `qa:fast`.
- **No Afform canonicalizer, Import behavior, YAML schema or translation
  records have been changed.** A real STAGE locale/provenance run and a
  genuine translated-edit/no-write round trip remain required to fix ML-001.


## 2026-10-20 — Bundle 5 QA documentation hotfix and Bundle 6 measured baseline (unreleased)

- User-run DDEV `qa:fast` passed the 321-test/2,326-assertion PHPUnit suite, source lint (197 PHP files), focused Bundle 5/6 checks, PHPStan and compatibility checks, but stopped at PHPCS: `PresenterImportFeedbackTrait::getImportReadiness()` lacked four `@param` annotations. Added explicit annotations for all six parameters; **the updated PHPCS and full `qa:fast` must be rerun in DDEV**, not reported as passed yet. The separate locked Composer audit found no advisories.
- Guarded DDEV STAGE read-only Bundle 6 profiling **PASS** (3 samples; 22 handlers, 22 scope types, 192 discovered inventory providers, 30 MB peak): provider inventory median 27.176 ms and maximum 366.372 ms; handler cold median 0.031 ms/max 10.912 ms; scope cold median 3.729 ms/max 55.779 ms. Scope warm results rounded to 0.000 ms at three-decimal reporting precision, not exact zero runtime.
- A one-process, three-sample measurement does not establish persistent latency or prove a safe discovery-cache invalidation contract. No caching, provider data, plan semantics or CLI behavior was modified in this hotfix.

## 2026-10-20 — Bundle 3/4 evidence and Bundle 5/6 continuation (unreleased)

- **Bundle 3 real STAGE result (user-executed):** The guarded disposable ContactLayout and ReportInstance CRUD test passed create/update, initial/update previews, repeat imports, round-trip, persisted value checks and idempotency. Token `cfgb3_6300c6ed82c8` cleaned up completely with both `Fixture cleanup PASS` and `BUNDLE 3 STAGE DISPOSABLE CRUD: PASS`. Independent-ID cross-environment certification remains a separate release requirement.
- **Bundle 4 real browser result (user-executed):** After `cv flush` and `drush cr`, the DDEV STAGE targeted Playwright suite passed 3/3, including Settings mode cards, lazy picker, focus return and unsaved-change handling. The preceding missing template element was consistent with stale rendered templates; both caches were refreshed together, so the exact cache responsible is unproven. Role/accessibility/responsive acceptance remains a broader QA gate.
- **Bundle 5:** Add operator-facing Import readiness reasons and recovery guidance without changing the reviewed-plan guard or Import engine. The CLI now refuses ambiguous `import --write`, conflicting `import --yes --dry-run`, and `export --yes`; supported reviewed apply, preview and export commands remain. Added dependency-free safety/regression checks.
- **Bundle 6:** Add an opt-in, STAGE-guarded, read-only handler/scope/provider-inventory timing tool with bounded samples and cardinality checks. **No production discovery cache, performance claim or schema/configuration change is made without measured data and invalidation evidence.**
- These Bundle 5/6 changes still need updated full DDEV `qa:fast`, browser acceptance for new copy, and runtime profiling; prior green `qa:fast` (321 tests / 2,326 assertions) predates this patch. No commit, push, release or deployment.


## 2026-10-20 — Bundle 3 guarded certification and Bundle 4 Settings UX (unreleased)

- Added a guarded, opt-in DDEV STAGE-only disposable ContactLayout/ReportInstance
  CRUD certification script. Its preflight requires the correct webroot/database,
  matching extension checkout and independently available API cleanup actions.
  It validates/preview-checks before writes and deletes only exact random
  fixture IDs in `finally`; an interrupted process still needs manual review.
  **No live STAGE certification has been run with this new script yet.**
- Added dependency-free negative tests proving the fixture refuses execution
  without explicit opt-in or from the wrong webroot.
- Settings scope mode cards now enhance (and submit through) the existing native
  mode select, keeping current server scope policies, dependencies, bulk action,
  and no-JS select behavior. Unavailable modes remain disabled.
- Added per-type on-demand current-item/missing-selector counts, modal selection
  counts, keyboard Tab/Escape focus behavior, opener focus restoration and stale
  request guards for repeated picker openings. Counts load **only when the
  picker is opened**; no eager provider inventory fetch was added.
- Added a dependency-free UI mode-state test, read-only DDEV targeted browser
  acceptance path, and adjusted stateful real-browser assertions
  to test the mode cards and picker focus. Full `qa:fast`, real browser smoke,
  guarded STAGE CRUD and cross-site independent IDs must be run on the updated
  DDEV checkout before considering Bundles 3/4 certified. No data migration,
  dependency change, delete-missing capability, tag, push or deployment.


## 2026-10-20 — Bundle 3 Contact Layout portability guard (unreleased)

- Block unresolved local `related_rel` values such as `44_ab` during Contact
  Layout YAML validation and direct Import. The adapter continues exporting
  valid relationship values as stable semantic references; no existing
  reference mapping, provider action, deletion policy or schema was changed.
- Added 20 database-free checks for semantic references across two simulated
  sites with different IDs, dry-run/no-write behavior, repeat-import
  idempotency, invalid local references, missing target references and
  invalid relationship directions. Confirmed the new validation regression
  failed against the uploaded source before the fix and passes afterward.
- The developer's prior DDEV QA and STAGE results predate this guard; full
  updated DDEV QA and real contributed-provider runtime certification remain
  required. Contact Layout had no existing STAGE samples. ML-001 remains open.

## 2026-10-20 — Bundle 2 STAGE verification and QA boundary follow-up (unreleased)

- **Bundle 2 STAGE:** User-run guarded disposable CRUD passed all Tag,
  UFGroup/Profile and UFField scenarios, including repeated imports,
  round trips, updates, reference guardrails, no-delete preservation and
  fixture cleanup. Original UFGroup repeat-import defect now passes on STAGE.
- **Bundle 3:** Real read-only ReportInstance samples=3 passed portable
  export/validate/dry-run. Three warnings exposed an unsafe legacy `name`
  array read when that optional key was absent; added a red/green regression
  and corrected the PHP precedence. ContactLayout had no representative STAGE
  records; real contributed-provider certification is still incomplete.
- **QA policy:** Production PHPCS, PHPCompatibility, PHPStan analysis targets
  and PHP 7.4 signatures no longer scan `tests/`. Test execution, regression
  scripts, mutation checks, source hygiene and PHP syntax lint stay enabled;
  a scope-regression guard prevents future accidental re-inclusion. The user's
  pre-change fast gate passed 321 PHPUnit tests/2,326 assertions but PHPCS
  failed on two test fixtures. A new full DDEV `qa:fast` rerun is required.
- No new provider delete rights, import bypasses, dependency changes, product
  version changes, push or deployment are included.


## 2026-10-20 — Bundle 2 follow-up and Bundle 3 safety (unreleased)

- **Bundle 2 Profiles:** Recognize equivalent comma-delimited YAML and API4
  array readbacks for the explicitly declared UFGroup `group_type` field when
  deciding whether a write is necessary. Genuine changes remain detectable;
  no field is ignored or made unwritable. Added six independent, dependency-free
  red/green checks. The guarded STAGE CRUD fixture now checks the repeat
  preview *before* a second write and reports only disposable fixture fields
  on mismatch. **The subsequent guarded STAGE rerun passed; see the newer checkpoint above.**
- **Bundle 3 Contact Layouts / Reports:** Count create/update only after
  successful API calls. Fail closed when ReportInstance APIv3 returns `is_error`
  on either reads or writes; a failed lookup must never imply "new record".
  Added 29 in-memory red/green accounting/error checks and a STAGE-only
  read-only Contact Layout/Report export/validate/dry-run evidence probe.
- Local checks do not replace a fresh DDEV `qa:fast`, provider runtime
  verification or any mandatory Beta2 release gate. No product version change,
  delete capability, dependencies or production deployment.

## Unreleased — Structural groundwork for Beta2 development (2026-10-16)

- **Bundle 2 disposable CRUD certification fixture (2026-10-19):** Added a
  STAGE-only, explicit-opt-in manual script for real Tag parent/child, Profile
  (UFGroup) and Profile Field (UFField) create/update, repeated imports,
  portable export/semantic references, rejection of missing dependencies,
  no-delete preservation and fixture cleanup. It fails closed outside the
  expected DDEV STAGE webroot/database. In-memory API4 simulation passed
  normal and forced-failure cleanup flows. **Actual STAGE writes and
  certification remain pending until the operator runs the script.** No
  production provider behavior or release gates were changed.


- **Bundle 2 — UFGroup/Profiles write accounting (2026-10-19):** The generic
  API4 importer, used by Profiles/UFGroup, now counts create/update only after
  the API4 operation returns successfully. Failure and dry-run regression
  cases were added to existing PHPUnit coverage. A guarded, read-only
  Drupal/Drush provider probe samples portable Tag, UFGroup and UFField
  export/validation/dry-run flows; it performs no writes. Local actual-handler
  red/green checks passed; full DDEV QA and runtime provider certification
  remain pending. Delete-missing and import-plan policy are unchanged.

- **2026-10-19 QA/security:** Fixed Bundle 2 fixture coding standards and raised Symfony YAML minimum versions to exclude CVE-2026-109413. Composer lockfile and security audit must be verified before CI approval.


- **Bundle 2 — Tag/Profile Field write accounting (2026-10-19):** Corrected
  the successful create/update counters to advance **after**, not before,
  API4 confirms each write. Dependency-free red/green tests cover failed and
  successful create/update operations for both adapters, and dry-run preview.
  No changes to provider admission, delete-missing, import-plan safety or
  business records. Real CiviCRM CRUD certification remains pending.
- **ML-001 fixture checkpoint (2026-10-19):** Synthetic EN/FR titles and
  nested labels still produce different Canonicalizer v2 hashes without
  translation provenance; real title edits remain detectable. ML-001 remains
  a P0 open release gate, and runtime-dependent work is deferred rather than
  changing source/import behavior speculatively. The supplied DDEV `qa:fast`
  results were green (319 tests, 2,304 assertions) before this Bundle 2 edit.

- **Bundle 1 diagnostics (2026-10-19):** Added a read-only CLI probe to
  compare locale-specific Afform API4 payloads and inventory available
  scanner/translation metadata on a disposable multilingual CiviCRM site.
  It does not change canonicalization or Import behavior, and ML-001 remains
  unresolved until trustworthy runtime translation provenance is established.


- **Fast QA contract guard (2026-10-16):** Fixed an undefined
  `@compatibility8.0` Composer alias revealed by the user's DDEV run.
  Added a dependency-free reference check before the expensive QA steps,
  promoted the now-clean CiviCRM coding standard to `qa:fast`, and restricted
  PHPCompatibility scans to the extension's source/test paths so generated
  `.phpstan-cache` content cannot create false compatibility errors. No
  production PHP, import behavior, provider capability, or YAML was changed.
  Latest supplied DDEV evidence at `a381b02` passed PHPUnit (319 tests,
  2,304 assertions), mutation checks and PHPStan; a fresh DDEV `qa:fast`
  run is required after this new Composer change.

- **R0.5 PHPStan test-helper discovery:** Register the existing PHPUnit
  source-contract reader in PHPStan `scanFiles`, so its global function is
  known to static analysis even though tests load it at runtime from method
  bodies. Fixes five `function.notFound` findings in the performance and
  extension-discovery tests without changing production code, contract
  assertions, or runtime behavior.

- **R0.4 QA/styling repair:** Fixed two stale mutation-test targets after
  R0.2 concern extraction: provider-inventory mutation now exercises
  `ExtensionProviderInventoryTrait`, and the immutable Import-plan mutation
  exercises `ConfigManagerImportReviewTrait`. The original deliberate
  safety violations, exactly-one/two mutation requirements, PHPUnit negative
  oracles, and restoration safeguards are retained. Added a dependency-free
  target/revert preflight in `qa:fast` so future source moves fail early.
- The DDEV follow-up at committed R0.3 (`85049f9`) passed **319 PHPUnit tests,
  2,304 assertions** but stopped at the stale provider mutation source path.
  PHPCBF fixed 2,079 formatting findings; its subsequent PHPCS output still
  reported 309, now addressed at their original sites (231 property docs,
  59 parameter docs, four generator return false-positives, 14 justified
  legacy/fixture filename exceptions, and one excess blank line). A fresh
  Composer PHPCS pass is required before claiming clean standards.
- Reverted three formatter-introduced trailing commas in PHP method parameter
  declarations (PHP 8-only syntax, incompatible with the project's PHP 7.4
  minimum). Added a dependency-free PHP 7.4 signature guard to `qa:fast` and three narrow PHPCS exceptions for the otherwise incompatible PHP-8-only trailing-comma formatting requirement.
  Focused source contracts and PHP lint passed; red/green PHPUnit mutation
  proofs and full `composer qa:fast` remain unverified in the source-only
  authoring environment. No Import execution/policy or provider data logic
  was changed. ML-001 remains open.

- **R0.3 hotfix / structural regression repair:** Restored `ConfigManager`'s
  private `isIgnoredPath()` compatibility bridge after Config Ignore extraction.
  Internal scope picker, staged export, managed archive and reviewed Import
  preflight paths continued calling it; its absence produced cascading failures.
  The bridge forwards to the existing `ConfigIgnoreRules` policy rather than
  duplicating matching rules. `ImportPlanStore` plan-ID validation and import
  write restrictions are unchanged.
- Repaired PHPUnit source-inspection tests following trait and JavaScript
  decomposition: performance/provider contracts now read explicitly included
  trait code; the scope-picker assertion checks its registered Settings script.
  The original fail-closed and pagination assertions remain intact.
- Added focused smoke assertions for internal ignored paths and the reviewed
  plan store (opaque IDs, integrity-preserving reads and single use). A local
  **non-PHPUnit** fixture runner reproduced six representative failures in the
  supplied R0.2/Bundle1 tree and their passing behavior after the hotfix.
  Existing PHP/Node contracts pass. Full DDEV `composer qa:fast` still needs a
  rerun. Whole-repository PHPCS formatting findings are tracked separately;
  they are not resolved by this functional hotfix.


- **Bundle 1 / A67-07:** Corrected Synchronize health classification. Matching
  Saved Config/Current CiviCRM values without an accepted baseline now report
  `NO_BASELINE`, not a confirmed `IN_SYNC`. Failed/incomplete provider scans,
  missing baseline tracking, and unresolved managed selectors no longer cache
  a misleading "In sync" health result. Scoped/filtered scans no longer replace
  the last complete site-wide health result. No import/write logic was changed.
- Added a focused 21-assertion PHP-only red/green regression to fast QA and
  updated existing state-classifier PHPUnit expectations. Full CiviCRM/DDEV
  execution remains deferred. ML-001 multilingual Afform normalization remains
  open pending authoritative source/translation metadata.

- **R0.2:** Decomposed all six production PHP files above 750 lines into 34
  cohesive state-preserving concern traits. The largest resulting production
  PHP file is 608 lines; 440 existing method bodies and public/private method
  signatures remain byte-identical to commit `b8463ca`. Retained explicit
  direct-loader includes for CiviCRM and legacy PHP bootstraps.
- Updated Alpha62–64 and Alpha68 lifecycle source contracts to inspect the
  explicitly included trait files without weakening any existing assertions.
  Added a 72-check direct-load/API composition smoke to `qa:fast`.
- Documented responsibility ownership and import/provider safety invariants in
  `docs/CODE_STRUCTURE.md`. This is a source-layout and maintainability change,
  not an ML-001 fix; CiviCRM/DDEV runtime and full Composer QA remain deferred.
- Split the 1,247-line browser entry point into `js/configmanager.js` (729
  lines) and `js/configmanager-scope.js` (531 lines), keeping Settings controls
  separately initialized using the same URL/JSON helpers. `AssetLoader` loads
  the Settings module first. Added a Node initialization/fallback regression;
  the original and split versions produced identical DOM-ready selector and
  document event registration sequences in a controlled no-provider fixture.

- Split Config Ignore rule ownership out of the oversized `ConfigManager`
  into `ConfigIgnoreRules` while retaining existing entry points, built-in
  patterns, CiviCRM settings migration, and ignore-only diff behavior.
- Split pure provider-identity selection and uniqueness/multiplicity rules
  out of `ExtensionHandler` into `ExtensionProviderIdentity`; provider API
  queries, caches, and import/delete decisions remain in the handler.
- Added a dependency-free 26-check refactor boundary smoke that passed against
  both the previous source and the extracted implementation. Added it to fast
  QA and documented the refactor-first development bundles.
- This is **not** an ML-001 fix or a Beta2-ready release. Oversized orchestration
  and discovery sections need additional controlled decomposition. Full
  CiviCRM runtime QA was not run in the authoring environment.

## Unreleased — QA migration safety and approved Beta2 priorities (2026-10-08)

- Corrected QA-003 source-hygiene classification: ignored and untracked Finder
  `.DS_Store` files generated in an existing Git checkout no longer block
  `composer qa:fast`. Direct source-hygiene remains strict; only local Composer
  QA sets `CIVICFG_LOCAL_QA=1`. A source ZIP without Git metadata, tracked Finder files,
  `__MACOSX`, and missing executable permissions still fail. No files are deleted.
- Added a disposable source-hygiene behavior regression to the default fast QA
  sequence and clarified the CLI installer test diagnostic for a missing or
  non-executable `bin/civicfg`.
- The latest DDEV logs also reported one CLI installer availability assertion
  failure (319 PHPUnit tests, 2,297 assertions) and later six ignored Finder
  metadata files. These are separate QA/worktree issues; post-change full
  DDEV/CI QA remains unverified, and ML-001 remains unresolved.

- Fixed a source ZIP packaging regression that removed executable permissions
  from 22 CLI/build/QA scripts. A clean reproduction of the reported
  `composer-audit.sh: Permission denied` (exit 126) passes after restoring the
  original file modes; the updated source archive preserves those modes.
- Run source hygiene **first** in `composer qa:fast` and reject missing executable
  permissions before downstream tests produce unrelated errors. The release
  builder also refuses to ship a non-executable `bin/civicfg`.
- QA-003 still requires a fresh DDEV and GitHub Composer run; the package-level
  checks do not establish ML-001 product correctness or Beta2 readiness.

- Fixed QA-003 source-package overlay compatibility: PHPUnit now excludes the
  **single obsolete ML-001 test path** if extraction over an existing
  development tree leaves it behind. The proper pending test remains runnable;
  no Afform canonicalization or Import behavior was changed.
- Recorded the user-confirmed 11-task P0/P1 Beta2 priority order across the
  current roadmap, status, implementation plan, QA, testing, README, and
  release policy. Optional Phase 2 P1 denotes planning, not a release promise.

- Preserved the ML-001 multilingual false-drift test as an explicitly executable,
  intentionally failing reproducer outside the default release-blocking PHPUnit
  discovery tree. No comparison, translation, or Import behavior changed.
- Added `composer test:ml001:pending` to keep the unresolved assertion easy to
  run without misrepresenting it as a passing test.
- Consolidated the approved task order and mandatory release evidence in
  `docs/BETA2_PRIORITIES.md`; keep this authoritative on later changes.
- On 2026-10-08, the **previous** DDEV and GitHub Action runs both reported
  321 tests / 2,306 assertions / one ML-001 failure. The repeated DDEV
  failure comes from the obsolete test path left in a ZIP-overlay checkout.
  The corrected PHPUnit configuration and documentation were source-verified,
  but a fresh DDEV/GitHub Composer QA run is still required to prove it passes.


## 0.1.0-alpha68.6.1-core

- Added a host-side DDEV Playwright prerequisite helper that installs the required browser libraries in the current web container and the pinned Chromium build for the normal DDEV web user.
- Added a DDEV-only targeted browser wrapper so read-only smoke QA self-prepares Playwright instead of failing after a container rebuild or restart drops system packages.
- Fixed the stateful DDEV browser wrapper to locate the active `civicrm.settings.php` and pass `CIVICRM_SETTINGS` explicitly to both fixture seed and cleanup, so `cv scr` no longer depends on being launched from the CMS document root.
- Kept all Configuration Manager production services and Alpha68 Import behavior unchanged; this is a QA harness/environment hotfix only.

> **Evidence boundary:** Alpha68.6 DDEV `composer qa:fast` passed with 319 PHPUnit tests / 2,304 assertions plus all configured mutation/static gates. The browser failures that triggered this hotfix occurred before application tests executed: missing Linux browser libraries and `cv` failing to locate `civicrm.settings.php`. Real DDEV browser rerun is still required.

## 0.1.0-alpha68.6-core

- Added a disposable DDEV browser fixture for A68-09 with real Option Group, Relationship Type, and deliberately blocked Custom Data state; fixture state is backed up and cleaned automatically.
- Added stateful Playwright proof that whole-import exclusion is unavailable, safe component exclusion builds a fresh reduced plan, refresh reconnects to the exact reviewed plan, and an unrelated Saved Config export invalidates the stale plan.
- Added a real reduced-Import apply flow that verifies the Last Import panel exposes Applied, Blocked, Excluded, and Remaining Difference after the safe reduced plan is applied.
- Fixed targeted Drupal browser authentication so explicit password login is repeatable across isolated browser contexts and DDEV one-time login URLs are generated fresh per test when no password is supplied.
- Hardened browser failure diagnostics so a closed page cannot mask the original authentication/setup failure.

> **Evidence boundary:** Alpha68.5 DDEV `composer qa:fast` is green with 319 PHPUnit tests / 2,304 assertions plus all configured mutation/static gates. The Alpha68.6 stateful browser suite is implemented and source-checked but still requires its first real DDEV execution. A deliberately induced browser-level partial-write failure remains pending rather than introducing a test-only production bypass.

## 0.1.0-alpha68.5-core

- Added one canonical Import outcome model for **Applied**, **Blocked**, **Excluded**, and **Remaining Difference**, reused by synchronous UI/API4/CLI and queued Import results instead of recomputing counts independently.
- Persisted reduced-plan exclusion metadata inside the immutable reviewed plan so later apply/queue results retain the same exclusion accounting; successful apply verifies Remaining Difference from a fresh post-import Synchronize diff.
- Kept partial queue failures accountable by returning the accumulated applied work plus the same compact outcome fields rather than only the final failing work unit.
- Replaced unsupported removal wording with **Export to Saved Config** / “remains in Current CiviCRM”; safe removal wording is shown only when delete-missing is actually allowed.
- Added focused accounting/unit coverage, a mutation proof for exclusion accounting, and an additional read-only Playwright Import safety smoke path.

> **Evidence boundary:** Alpha68.4 was reported green on DDEV with 315 PHPUnit tests / 2,278 assertions plus all mutation/static gates. Alpha68.5 passes dependency-free syntax/contracts/source hygiene in the authoring environment; the vendor-dependent DDEV suite and real browser run must be rerun for this new alpha.

## 0.1.0-alpha68.4-core

- Grouped missing managed Import dependencies into order-independent deterministic review components with affected types, Saved Config files, blocker reasons, and planned actions.
- Added explicit **Fix and preview again** and proven-safe **Exclude component and build new preview** paths, showing the complete conservative exclusion scope and remaining Import scope before confirmation; unsafe or whole-import exclusion remains blocked.
- Recomputed every exclusion server-side, discarded prior UI review state, reran complete validation/preflight, and issued a new immutable plan ID instead of mutating an approved plan.
- Added the same reduced-preview boundary to API4/CLI, lifecycle cleanup for reduced-plan session state, focused unit/mutation coverage, and UI contracts.
- Extracted Import action orchestration from `MainPage.php` and kept the page below 1,000 lines while the dependency/exclusion policy lives in a focused service.

> **Alpha68.4 validation:** maintainer DDEV `composer qa:fast` passed with 315 PHPUnit tests / 2,278 assertions plus the configured mutation/static gates. Playwright execution was blocked by missing Linux browser libraries in the DDEV image.

## 0.1.0-alpha68.3.2-core

- Removed unused delete-phase state from the immutable Import-plan PHPUnit fixture after PHPStan correctly reported it as write-only dead code.
- Kept the fixture behavior focused on the create/update write boundary it actually asserts; no production Import, delete-missing, queue, provider, or Saved Config behavior changed.

## 0.1.0-alpha68.3.1-core

- Fixed reviewed-plan tamper validation so an extra or unknown submitted type cannot be normalized away and silently treated as the original reviewed type selection.
- Corrected the queue regression expectation to use the actual `import_preflight` action while separately asserting the user-facing `preflight` phase.
- Strengthened the regression test to prove the exact reviewed type selection still validates before the tampered selection is rejected.

## 0.1.0-alpha68.3-core

- Bound Import apply to an immutable server-side reviewed plan instead of trusting mutable browser/API/CLI type values.
- Persisted private short-lived plan IDs with integrity checks and fingerprints for site/sync-root identity, Configuration Scope + Config Ignore, manifest, provider/runtime capability, implementation version, managed Saved Config content, and managed Current CiviCRM state.
- Reused an unchanged reviewed plan across Import page refresh/reconnect; stale, expired, tampered, wrong-site, wrong-scope, changed-provider, changed-Saved-Config, or changed-Current-CiviCRM plans fail closed before new writes.
- Required the same reviewed plan boundary for synchronous UI, persistent queue, API4, and `civicfg import --yes --plan <plan_id>`. Direct write-mode service calls without a reviewed plan are rejected.
- Kept existing per-handler before-write and before-delete conflict checks as a second safety barrier, and made reviewed plans single-use after apply starts.
- Added plan-store, stale-state, queue-boundary, CLI/API, lifecycle, refresh/reconnect, and mutation regression coverage.
- Corrected extension-provider request filtering so colon-delimited semantic provider type keys are preserved.
- Kept Export behavior isolated from Import review-plan state; no provider received broader CRUD/delete authority.

## 0.1.0-alpha68.2.1-core

- Fixed the stale missing-dependency PHPUnit expectation to match the already-adopted **Saved Config** / **Current CiviCRM** terminology.
- Renamed the focused regression method for the same terminology; production validation/import behavior is unchanged.
- This is a test-only hotfix for the Alpha68.2 QA failure reported on DDEV.

## 0.1.0-alpha68.2-core

- Kept normal Settings management cards unchanged while adding a collapsed **Other detected providers** section for provider inventory entries that are discovered but are not represented by a configurable Settings card.
- Clarified the inventory count: provider entries discovered from installed extensions are not the same thing as configuration types that Configuration Manager is prepared to manage.
- Grouped additional providers into client-facing safety states: **Managed through Extensions**, **Create + update through Extensions**, **Export + compare**, **Review only**, **Not offered separately**, **Cannot be managed automatically**, and **Unavailable**.
- Kept extension keys, API/entity identifiers, action metadata, reason codes, and raw provider diagnostics behind **Technical details** instead of exposing them in the normal explanation.
- Preserved fail-closed admission and scope behavior: provider discovery remains metadata-only and this checkpoint grants no new create, update, delete, or import authority.
- Added independent provider-classification/selection tests, a deliberate hidden-provider mutation proof, and a Playwright user-flow regression for the progressive-disclosure boundary.

> **Evidence boundary:** dependency-free source/behavior checks are recorded in `docs/RELEASE_NOTES_0.1.0-alpha68.2-core.md`. A real CiviCRM browser/runtime pass is still required to validate the actual provider mix and layout on DEV. ML-001 multilingual canonicalization remains a separate later-Alpha blocker before Beta2.

## 0.1.0-alpha68.1-core

- Corrected Settings capability presentation so handlers that intentionally disable delete-missing show **Create + update** instead of **Full management**. Fully managed handlers now use the shorter **Managed** label. No provider received broader create, update, or delete authority.
- Kept runtime safety downgrades canonical in provider inventory: a provider declared as fully managed but found export-only at runtime remains **Export + compare** instead of being re-promoted by static metadata.
- Replaced redundant **Not Yet Saved** prose with an explicit Export next action, while keeping destructive Import wording conservative for types whose automatic removal is not proven safe.
- Hid collision-resistant Profile Field filename/hash suffixes from normal Synchronize, Import, and Export cards. User-facing titles now come from semantic Profile Field identity where available, while the real Saved Config path remains unchanged and is still available in Synchronize details.
- Finished a bounded client-facing terminology cleanup around **Saved Config** and **Current CiviCRM** while retaining **YAML** when the literal `.yml`/`.yaml` file format is the subject.
- Recorded multilingual false-drift issue **ML-001** as a later-Alpha/Beta2 blocker. Language canonicalization is deliberately not changed in this maintenance build.

> **Evidence boundary:** local source/unit/static QA is recorded in `docs/RELEASE_NOTES_0.1.0-alpha68.1-core.md`. Multilingual normalization, real CiviCRM runtime validation, and browser validation remain separate follow-up work.

## 0.1.0-alpha68-core
- Separated automatically protected ambiguous export objects from user-selected Monitor only scope in the UI: Last Export now calls these Review only, exposes the affected Saved Config paths, and explains why automatic create/update/remove is disabled.

- Reset stale Configuration Manager scope/dependency, watch/health, and browser operation-result state on uninstall/fresh install; missing baselines now suppress stale Last Export/Last Import panels even when a browser session outlives a CLI reinstall.
- Preserved the existing Configuration Manager page structure while simplifying client-facing terminology to Saved Config, Current CiviCRM, Not Yet Saved, and Not in Current CiviCRM.
- Added total and per-type Saved Config counts to the existing UI plus persistent Last Export and Last Import result panels with compact created/updated/unchanged/removed/warning/error summaries.
- Simplified long-running progress wording to parts and items checked, kept unknown totals explicit, and deliberately omitted unproven ETA calculations.
- Added queued-export created-versus-updated accounting before publish so the persistent result can distinguish new Saved Configs from changed ones without weakening atomic publication.
- Unified export result accounting so synchronous/API exports and queued exports classify creates versus updates at the staged-workspace preview boundary, and completion notices now render from the same normalized summary as Last Export.
- Hardened targeted Playwright QA for Drupal Buildkit/DDEV: prove a Drupal session before CiviCRM access checks, distinguish bad login from missing Configuration Manager permission, fail early when Chromium is missing, and prefer a local Drush one-time login for `.ddev.site` targets so DEV/STAGE smoke tests do not depend on hard-coded site passwords. Added `npm run test:ui:dev` and `npm run test:ui:stage` quick commands.
- Clarified extension-owned provider visibility: only proven-safe managed providers appear in the filter, with detected monitor-only/unsupported providers reviewed in Settings. Added compact next-action guidance for failed operation summaries while broader structured error/CRUD work remains on the Alpha68 roadmap.

> **Evidence boundary:** source-level and local QA must pass before this checkpoint is treated as DEV-validated. Real browser/runtime validation remains required.

## 1.0.0-beta1

- First clean beta release of the alpha64 real-world hardening line. The runtime behavior is intentionally unchanged from the alpha64 code that passed the supported-PHP QA matrix, stress gates, hook/CLI coverage, dependency audit, and production-package checks.
- Promotes the release metadata to `1.0.0-beta1` / `beta` and keeps the tag-to-`info.xml` identity gate so `v1.0.0-beta1` can only publish this exact version.
- Official installation remains the attached runtime-complete `civi.config.manager-1.0.0-beta1.zip`, which contains extension runtime code/assets plus locked production `vendor/` dependencies only. Repository tests, docs, scripts, Composer metadata, logs, and CI files are not included in that installable artifact.
- The Git repository/tag remains the auditable source tree used to run release QA. Downstream deployment/package manifests that require a production-clean payload should consume the GitHub release ZIP rather than GitHub's automatic source archive.

> **Beta1 validation boundary:** this is the first clean beta intended for controlled real-project deployment. Continue validating WordPress and Drupal Export -> immediate Synchronize -> repeat Export, the BMT CiviRules ambiguity case, and DEV-only Import before broader production promotion.

## Older development history

Alpha67 and earlier development entries are preserved in [`docs/history/CHANGELOG_PRE_ALPHA68.md`](docs/history/CHANGELOG_PRE_ALPHA68.md). The protected `1.0.0-beta1` entry remains above because it is still the release baseline.
