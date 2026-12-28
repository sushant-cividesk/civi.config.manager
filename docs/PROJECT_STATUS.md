# Configuration Manager project status

## 2026-12-28 — Beta 2 stabilization

At bdfd82f the DDEV pair passed both stale-plan rejection paths, reviewed create/update/no-write repeat, one-time plan consumption, preservation of unselected French data, managed re-export with zero diff, fresh en_US/fr_FR/hi_IN title lookup and fixture/state cleanup. Fast QA passed 328 tests and 2,342 assertions; locked audit found no advisories; targeted browser QA passed three checks per site. The tree was clean and five commits ahead of origin/main in the developer's report.

ML-001 remains open for native file-backed layout and browser rendering, existing locale-specific YAML handling and the release matrix. See [runtime evidence](ML-001-RUNTIME-EVIDENCE.md). Rebuild previews created before the expanded implementation fingerprint.

Settings follow-up: provider picker feedback now distinguishes ordinary configuration from workflow-specific Revert recommendations, reports missing selections separately and explains that selection is not persisted until Settings is saved. Added targeted translation-scope and search regressions; updated DDEV browser evidence is required.

## 2026-12-25 — ML-001 integration candidate

The 73333cd baseline passed 325 PHPUnit tests and 2,334 assertions. The DEV registration regression reproduced the missing handler. The opt-in shared translation handler now awaits PHP QA, guarded DEV verification and cross-environment reviewed-plan acceptance. ML-001 remains open.

## Beta 2 stabilization · 2026-12-25

Current tested baseline `9c80e00`, including `c6e0e22`. Preserve Beta 1. Use the following queue ahead of historical notes.

| Required work | Evidence and next check |
|---|---|
| QA-003 | DDEV pair check, audit fixture, fast QA (321 tests / 2326 assertions), and targeted browser tests (DEV 3/3, STAGE 3/3) passed. Locked YAML advisory and hosted CI matrix remain open. |
| ML-001 | STAGE compared 140 forms with zero locale-only export differences and detected a source edit. DEV recovered after the local CiviMobileAPI compatibility fix and cache flush. Both sites bootstrap successfully, with multilingual capability preserved on DEV. Translation-only edits and a multilingual round trip remain open. |
| A69-05 and B2-02/03 | Keep the earlier disposable provider evidence. Site separation passed (23 types per site; 1114 DEV and 407 STAGE saved files). Next prove different-ID mapping, protected unrelated data, clean re-export and zero repeat writes through the supported entry points. |

Run `bash tests/ci/ddev-pair-check.sh` inside Buildkit. A pass checks environment separation only. It does not authorize a write or establish provider portability.

## 2026-10-20 — GitHub Actions PHP-matrix regression hotfix

**Observed in screen recording:** `QA - Fast` passed on PHP 8.3 but failed on PHP 7.4 and 8.1 at `tests/ci/bundle2-profile-type-smoke.php:24`. The test aliased PHP's built-in `stdClass` to an API4 placeholder. PHP versions before 8.3 do not support class aliases of internal classes; PHP 7.4 emitted a warning and the smoke subsequently failed, while PHP 8.1 terminated with `ValueError`. This is a **test-fixture compatibility defect**, not evidence of an Import or Profile handler runtime regression.

**Fix:** Replace the internal-class alias with a user-defined no-op stub. Keep the existing tests that compare equivalent UFGroup `group_type` array/CSV values, genuine changes, and no-write behavior. Add a fixture-class reflection guard so the mistake is detected even when a newer PHP runtime permits internal-class aliases. Local PHP 8.4 smoke **PASS (7 checks)**; no executable application code changed. **Still required:** rerun GitHub Actions `QA - Fast` on PHP 7.4, 8.1, and 8.3. The last DDEV suite passed before this fixture-only change.

## 2026-10-20 — ML-001 source-locale stabilization (not full multilingual sync)

Actual guarded STAGE diagnostic: CiviCRM 6.17.2, `dcivistagecivi_jwy32`, both `en_US` and `fr_FR` negotiated, 77/139 Afforms with locale-dependent values and one with layout drift; in-memory hook-provided `Save`/`Enregistrer` title translated while layout stayed identical. CiviCRM reports `is_multilingual=false` with null legacy multilingual settings; this is UI/gettext locale switching, not legacy database multilingual mode. Existing source provenance for sampled hook forms was unavailable.

**Source-level fix:** The built-in `formbuilder-afforms` handler pins API4 `get` calls used for Export, Synchronize and existing-record Import lookup to `en_US`. This makes its Saved Config source projection invariant under the operator's current locale; it preserves titles/layout and source changes rather than weakening fingerprints. Other API4 handlers, API writes, the canonical schema and stored YAML remain untouched. Added a standalone source-locale handler test (red before/green after), two QA script guards and a read-only real STAGE proof (not yet executed). The original green DDEV `qa:fast` (321 tests/2,326 assertions) predates this production change; DDEV rerun pending.

**P0 remains OPEN:** This stabilizes gettext-derived source projection only. It does not export CiviCRM's separately stored translations, detect French-only `TranslationSource` changes, migrate existing French-language YAML or certify cross-environment portability. No live STAGE writes were made. The multi-language synchronization acceptance gate remains blocked until genuine translation edits and no-write Import round trips have been demonstrated in a disposable multilingual runtime.

## 2026-10-20 — Latest DDEV QA and ML-001 STAGE diagnostics

Developer-confirmed `main` HEAD `2a24ce3` passed the complete DDEV `composer
run qa:fast` pipeline after the PHPCS parameter-annotation hotfix: 321 PHPUnit
tests / 2,326 assertions, 197 PHP syntax checks, PHPCS, PHPStan, mutation
regressions and PHP 7.4/8.0/8.3 compatibility; locked Composer audit found no
advisories. The isolated direct `phpcs` command lacked the CiviCRM sniff path
but the project Composer alias passed, so that command's failure is not a
remaining product defect. Bundle 6 STAGE was profiled twice with comparable
27-28 ms median inventory times over 192 providers; no cache is justified.

**ML-001 remains OPEN P0.** The developer reports enabling multiple languages
on disposable DDEV STAGE. A new stage-guarded read-only probe can now test
locale negotiation and compare real Afform API4 outputs, plus an ephemeral
`civi.afform.get` form backed by real `ts()` translation. This is preparatory
reproduction, not a canonicalization or Import change. The Stage probe has
**not** yet been executed and no actual multilingual source/translation
provenance or genuine edit has been verified. See
`docs/ML-001-RUNTIME-EVIDENCE.md` and `docs/TESTING.md`. No production data,
CiviCRM handlers, canonical fingerprint schema or Import behavior was changed
in this diagnostic increment.


## 2026-10-20 — Latest QA/profiler evidence and narrow PHPCS hotfix

**Developer-run DDEV on Bundle 5/6 source:** PHPUnit **321 tests / 2,326 assertions PASS**; 197 PHP source files lint clean; Bundle 5 Import-readiness (9) and CLI (16) checks PASS; Bundle 6 guard checks PASS; PHPStan and PHP compatibility checks PASS; Composer locked security audit found no advisories. `qa:fast` nevertheless **FAILED at PHPCS** because `getImportReadiness()` did not document four method parameters. The hotfix documents the six arguments without altering executable Import or CLI behavior. **The post-hotfix DDEV full QA result is not yet available.**

**Bundle 6 actual read-only STAGE profile:** Three bounded samples, 22 handlers, 22 scope types, 192 inventory providers, peak memory 30 MB. Median inventory 27.176 ms, maximum 366.372 ms; median cold scope 3.729 ms, maximum 55.779 ms; median handler registration 0.031 ms, maximum 10.912 ms. Scope warm timings displayed 0 ms because readings are rounded to three decimal places. First-use initialization appears more expensive than subsequent calls, but three samples in one PHP process cannot establish representative cross-request performance. **A66-05 cache implementation and safe invalidation remain OPEN.** Avoid adding a persistent cache without a reproducible bottleneck and extension/schema invalidation tests.

## 2026-10-20 — Latest verified STAGE results and Bundle 5/6 development

**Authoritative source:** User-provided `civi.config.manager(20261020-105434).zip`, local `main` HEAD `19aca94` (4 commits ahead of recorded `origin/main`), with tracked source content clean. ZIP extraction loses executable bits for 24 scripts; restored locally from Git's mode `100755` before working or packaging. This does **not** represent pre-existing source-code modifications. Latest user-reported `qa:fast` passed 321 PHPUnit tests / 2,326 assertions, PHPCS, PHPStan, PHPCompatibility and dependency audit before Bundle 5/6 changes.

**Bundle 3 — STAGE CRUD tested:** DDEV STAGE database `dcivistagecivi_jwy32` guarded disposable run completed for ContactLayout and ReportInstance (create/update, preview, repeat, export round-trip, idempotency). Exact random fixture `cfgb3_6300c6ed82c8` cleanup PASS; zero matching objects remain. This certifies the tested STAGE path only; cross-site independent-ID and release-matrix tests remain required.

**Bundle 4 — targeted STAGE browser tested:** User ran `npm run test:ui:stage` after `cv flush`/`drush cr`, yielding 3/3 Playwright tests PASS, including Settings mode cards and on-demand item picker. The prior missing markup after a failed test was resolved by those cache rebuilds; which cache was stale was not isolated. Role-specific access, screen reader/keyboard breadth, responsive viewport and Save/permission boundary remain release-verification obligations.

**Bundle 5 — newly implemented in this uncommitted patch:** Import readiness explains the specific preflight gate (permission, dependencies, validation, no changes, missing reviewed plan), keeping the server-side plan, permissions and error accounting unchanged. CLI rejects write-like ambiguous flag combinations instead of silently mapping them to a non-preview request. Dependency-free negative/positive tests were added; full updated DDEV QA is pending.

**Bundle 6 — measurement instrumentation, no premature caching:** A new guarded, read-only DDEV STAGE profiler measures cold handler registration, cold/warm scope types and provider inventory latency, with bounded samples, cardinality and environment checks. No real STAGE timings have been submitted yet, so A66-05 discovery-cache implementation/invalidation and demonstrated performance improvement remain **open**. No claim of Bundle 6 optimization or performance certification is made.

**Beta2 remains unreleased.** ML-001 multilingual drift, independent cross-environment portability, mandatory QA/compatibility/adversarial/packaging gates and approval are outstanding. Historical project notes below are retained.


## 2026-10-20 — Latest Bundle 3/4 implementation checkpoint

**Baseline:** The user's latest observed local `main` commit was `dc3baf2`
(three commits ahead of the last observed remote-tracking commit `0fcf6d65`).
DDEV `qa:fast` passed 321 tests / 2,326 assertions, PHPCS, PHPStan, static
PHP 7.4/8.0/8.3 scans, mutation proofs and locked audit **before this next
uncommitted Bundle 3/4 change**. The user-run guarded STAGE Bundle 2 test
passed with zero fixture residue. The Bundle 3 read-only probe verified three
ReportInstances but had no ContactLayout samples.

**Bundle 3:** The ContactLayout semantic reference validation guard and previous
ReportInstance accounting/legacy-read fixes are preserved. A new opt-in guarded
STAGE disposable CRUD script covers ContactLayout and ReportInstance. Negative
local guard tests pass. **Real STAGE CRUD results are not available**; do not
mark contributed providers certified. Cross-environment independent record-ID
proof remains a required release gate.

**Bundle 4:** The native scope-mode select still owns POST values; with JS
available it is enhanced into labeled radio cards for All, Selected, Watch,
and Ignore. Unavailable choices and site-defined override restrictions remain
disabled. Picker item totals are loaded on demand (not at page render), with
visible missing-selector counts, selection counts and keyboard focus handling.
Existing group search, bulk changes, unsaved warning, dependency guidance and
lazy item options are unchanged. JavaScript/unit and browser acceptance checks
are prepared; actual logged-in browser/role testing is pending.

**No commits, pushes or deployment were made in this preparation.** ML-001
remains a mandatory unresolved P0 item and all other Beta2 release gates apply.


This is the durable implementation checklist and decision log. Update it in the same change as code, tests, or a changed decision. `info.xml` is authoritative for the development version; `CHANGELOG.md` records completed work.

The **user-confirmed P0/P1 task order (2026-10-08)** and mandatory evidence
are maintained in [Beta2 priorities](BETA2_PRIORITIES.md). The exact order is
QA-003, ML-001, A69-05, B2-02/03, A67-04/06, A68-09, B2-04/05,
B2-06/07, B2-08/09, UX-002, then Phase 2. A67-04/06, UX-002, and
Phase 2 remain optional; Phase 2 P1 is planning priority only, **not a
commitment to add new features before Beta2**. No order change waives a release gate.

## 2026-10-20 — Current uploaded checkout and Contact Layout portable references

The user-uploaded `civi.config.manager(20261020-095024).zip` is on local
`main` at `087c458` with a clean tracked worktree, two commits ahead of its
recorded `origin/main`. The latest user-run DDEV `qa:fast` passed 321 PHPUnit
tests / 2,326 assertions, PHPCS and PHPStan, PHPCompatibility scans and
Composer audit. Guarded STAGE Bundle 2 disposable CRUD passed with complete
cleanup. The later STAGE Bundle 3 probe showed three ReportInstances with
no warnings, all in-sync, but no ContactLayout sample; Bundle 3 was therefore
INCOMPLETE, not failed or certified.

A source-level Bundle 3 safety regression found that ContactLayout validation
accepted raw `related_rel: 44_ab` in Saved Config even though 44 is a local
RelationshipType ID. That could let an environment-local relationship
reference through preflight. A minimal ContactLayout-only guard now rejects
that raw value in both validation and direct import; the existing export
conversion still turns valid local IDs into stable semantic references.
Twenty database-free checks cover portable Group, Profile, Custom Group and
RelationshipType resolution across two simulated sites with different IDs,
repeat no-write imports, missing references, and invalid directions. The
unsafe-value regression failed on the uploaded source and passed after the
change. Source QA in this review does not replace a full updated DDEV
`qa:fast` or guarded real contributed-provider CRUD/cross-environment proof.
No delete capability was enabled; ML-001 and mandatory Beta2 release gates
remain open. No commit, push or deployment was performed in this review.

## 2026-10-20 — Latest DDEV evidence, QA scope and Bundle 3 follow-up

The user has committed the Bundle 2/3 source fixes locally as `9f735b34`
(`main`); the last reported remote-tracking commit remains `0fcf6d65`.
Two test-fixture files were modified locally by PHPCBF afterward; the exact
remaining DDEV working tree should be checked before applying new changes.
No push or deployment is evidenced.

**Bundle 2 verified on guarded DDEV STAGE:** complete Tags, UFGroup/Profile,
and UFField create/update, previews, repeated imports, round trips,
no-delete preservation and reference guards. Fixture cleanup: PASS, zero
remaining records. This resolves the original UFGroup repeat-import
certification failure on that STAGE version. It does not establish the
cross-environment portability, version matrix or other Beta2 release gates.

**Bundle 3 incomplete:** read-only ReportInstance sample export/validate/
dry-run PASS (three skips), but the probe logged a PHP warning due to a
legacy report without a `name` key, and no ContactLayout sample exists on
this STAGE site. The warning has a dependency-free red-before/green-after
regression and a narrow corrected `name` fallback. A fresh STAGE probe and
contributed-provider CRUD/portability evidence remain outstanding.

**Fast QA:** the user observed 321 PHPUnit tests / 2,326 assertions PASS on
`9f735b34`, but the full `qa:fast` then FAILED PHPCS because two `tests/ci`
fixtures had style issues. On request, production-only PHPCS, compatibility,
PHPStan targets and the PHP 7.4 signature scan exclude the entire `tests/`
tree; PHPUnit, source hygiene, behavioral regressions and PHP lint still
include tests. Rerun `qa:fast` in DDEV before calling the updated pipeline
passing. All mandatory Beta2 release gates, including ML-001, remain open.

## 2026-10-20 — Prior uploaded source checkpoint (historical)

Latest user-supplied checkout `civi.config.manager(20261020-073615).zip`:
`main` at `0fcf6d65f6de7c204a133756dc515699d297f190`, archived Git
working tree clean. The user supplied DDEV results showing `qa:fast` green:
**321 PHPUnit tests, 2,326 assertions**, mutation proofs, PHP syntax/PHPCS,
PHPStan 0 errors, and PHPCompatibility scans for 7.4/8.0/8.3.
These results are for **the uploaded baseline before this new patch**, not a
fresh QA run on the modified source.

The real guarded STAGE CRUD run had passed Tag create/update/round-trip and
Profile create, then **FAILED** at unchanged Profile repeat import:
`update=1, skip=0` (expected `update=0, skip=1`). No Profile Field CRUD was
reached, and automatic fixture cleanup confirmed zero residue. The codebase
change in this checkpoint narrows Profile group-type comparison to its
explicitly declared comma-serialized `group_type` field: API4 array readbacks
and equivalent comma-delimited YAML compare equally, while changed values
still count as changes. Dependency-free tests were red on the uploaded source
and now pass (6 checks). **The actual failing STAGE path has not yet been
rerun; Bundle 2 is not certified.** The STAGE fixture now checks repeat
preview before any second write and prints limited fixture readback on failure.

**Bundle 3 has started at the source/QA level.** ContactLayout and
ReportInstance handlers counted attempted writes before successful API
responses. ReportInstance additionally interpreted APIv3 `is_error` read
results as empty lookups, risking unwanted creation. Both issues now fail
closed and report correct counts; 29 dependency-free failure/success checks
went red/green. A new STAGE-only **read-only** probe for real ContactLayout and
traditional ReportInstance providers is prepared but **not yet executed**.
No contributed-provider create/update/portability certification is claimed.
ML-001 and all other mandatory Beta2 release gates remain open.



The user ran `composer run qa:fast` on the 2026-10-19 QA-prevention
source and reported green DDEV results: PHPUnit 319 tests / 2,304 assertions,
mutation proof suites, CiviCRM PHPCS, PHPStan, PHP 7.4/8.0/8.3 compatibility,
and source/UI contracts. This closes the **fast QA housekeeping checkpoint**,
not the real-runtime/release-certification gates.

For ML-001, a disposable **source-level** synthetic Afform fixture with
`af_test_multilingual` and EN/FR labels (`Household Name` / `Nom du foyer`;
`Household` / `Foyer`) was compared through the real Canonicalizer v2.
Locale-only strings produced different hashes (required: same); a genuine
title change also changed the hash (required: different). There were no DB
writes. Neither DDEV site supplied trustworthy working multilingual
translation provenance (`dcivi-stage` single-locale, `dcivi-dev` unrelated
bootstrap/schema failure). **ML-001 remains unresolved P0.** Do not drop
translated fields or claim an end-to-end fix; resume on a disposable
multilingual runtime later, not by rebuilding unrelated DDEV installations.

**Bundle 2 started:** Both Tag and UFField adapters counted attempted
create/update writes before API4 success. A dependency-free red/green smoke
reproduced the false-success accounting and now checks failed/successful
create/update and read-only dry runs (26 checks). Changed only counter
placement after API4 success, preserving identity mapping and no-delete
policies. This updated source has **not** undergone a subsequent DDEV
`qa:fast` run or real-provider import/export testing. Continue A69-01/02
real-runtime certification without mutating production data.

## 2026-10-19 DDEV continuation (source checkpoint; not final QA)

New user-uploaded code: `civi.config.manager(20261019-093637).zip`, Git
`a381b02` on local/remote `main`; only uncommitted change was whitespace
in `composer.json`. Composer dependencies were installed in DDEV, but the
missing `compatibility8.0` and `test:composer-script-refs` scripts showed
that the previous QA-prevention patch was not applied there. This development
checkpoint applies the previously prepared QA correction to that source,
removes the whitespace-only line, and adds
`tests/manual/ml001-afform-evidence.php` for READ-ONLY runtime evidence.
No Afform comparison/import behavior was changed. DDEV `qa:fast` after this
checkpoint remains **unverified**; ML-001 P0 remains open. Once DDEV passes,
collect multilingual Afform runtime provenance before attempting a fix.

## 2026-10-16 latest DDEV review and development handoff

Authoritative uploaded source: `civi.config.manager(20261016-111614).zip`,
latest user-reported Git commit `a381b02` (local main; user-reported
`origin/main` remains at `db671546`). **Confirmed in user-supplied DDEV log:**
319 PHPUnit tests / 2,304 assertions pass, all five mutation proofs and
PHPStan pass, and the CiviCRM style check passes. The complete fast rerun
found an undefined Composer `@compatibility8.0` script alias; a bare
PHPCompatibility scan had also inspected generated `.phpstan-cache` files.
This bounded maintenance change adds the alias, a zero-dependency alias
validator, blocking coding standards, and explicit compatibility source paths.
It does not change production behavior. **Post-change Composer QA in DDEV is
not yet proven green.** Prioritize ML-001 multilingual Afform false drift next,
using the read-only evidence plan in `ML-001-RUNTIME-EVIDENCE.md`, and then
proceed to core provider stability. Do not reopen the structural refactor.

## 2026-10-16 development-first structural checkpoint

R0.1 extracted `ConfigIgnoreRules` and `ExtensionProviderIdentity` in commit
`b8463cafd011e52a10e8c0f1d5e20f0ae95a1a26`. R0.2 has now reorganized
the six oversized production classes into 34 cohesive stateful concern files;
the largest production PHP file is 608 lines. All **440** original method
bodies and reflection method interfaces remain unchanged. The frontend JS was
also split into 729/531-line main/Settings modules with no build tool. The 26-check
boundary and 72-check direct-load composition smokes pass, along with basic
architecture/UI contracts. This is **source-layout completion, not real
CiviCRM functional certification**. Advanced DDEV/runtime QA is deferred.
See [code structure](CODE_STRUCTURE.md) and
[development bundles](BETA2_DEVELOPMENT_BATCHES.md). The next development
bundle is ML-001/A67-07; no Beta2 functional bug has yet been resolved by
this structural change. Mandatory release requirements remain unchanged.

## 2026-10-16 R0.4 focused QA/standards repair

**Latest supplied DDEV evidence:** R0.3 at `85049f9` passed PHPUnit
(319 tests, 2,304 assertions) and the earlier structural/behavior contracts.
The remaining `qa:fast` failure was the provider-inventory mutation harness:
it still edited `ExtensionHandler.php` after its inventory body moved to
`ExtensionProviderInventoryTrait.php`. The immutable reviewed-Import-plan
mutation harness had the same pre-split source-path defect, discovered before
that later step could run. Both original red/green oracles are retained and
both target scripts now verify their mutations and source restoration before
external PHPUnit execution. They have **not** been proven red/green in this
source-only environment, which has no Composer/vendor.

**Standards/compatibility:** The user's PHPCBF pass fixed 2,079 findings.
The next PHPCS output still had 309 errors across 70 files, primarily missing
property/parameter documentation; the mapped 309 sites have been corrected
without changing application behavior. 14 intentional CiviCRM legacy/fixture
filename warnings and four legal Generator early returns have narrowly scoped
`phpcs:ignore` comments. In addition, three formatter-introduced PHP 8-only
parameter-list trailing commas have been removed to preserve the PHP 7.4
minimum; a dependency-free signature check now runs early in `qa:fast`.
PHP syntax and available source-only checks pass; **fresh DDEV PHPCS,
PHPCompatibility and both PHPUnit mutation red/green tests remain required**
before considering the QA regression/standards checkpoint closed. The current
work must not change provider authorization, Import YAML or deletion safety.
ML-001 remains P0/open; no new feature bundle has started.

## 2026-10-16 Bundle 1 functional checkpoint

**Hotfix R0.3 (structural regression, 2026-10-16):** User-run DDEV `qa:fast`
(HEAD `aa9b0e9`) completed source/structural checks but stopped at PHPUnit:
319 tests, 11 errors and 16 failures. The errors had a confirmed root cause:
R0.1/R0.2 extracted Config Ignore policy while internal callers retained
`$this->isIgnoredPath()`; the owning `ConfigManager` method had been omitted.
The resulting scope/staging failures also cascaded into Import-plan, reduced
plan, dependency and preflight failures. Independent file/trait/JS inspection
assertions had not all been relocated with the source layout.

**Local hotfix evidence:** Restored the private forwarding method, updated only
three stale PHPUnit source-inspection files, and added regression checks for
internal ignore paths and reviewed-plan store IDs. Six representative tests
were red against the supplied baseline and green after this hotfix using a
lightweight local harness (not PHPUnit); all available fast PHP/Node contracts
passed. No production DB operations or destructive imports were executed.
**Later DDEV evidence confirms 319/319 PHPUnit tests passed** at R0.3,
but the following mutation step could not find its old source target.
R0.4 addresses this and the post-PHPCBF style findings as described above.
`ML-001` remains P0/open.


**A67-07 locally implemented:** `NO_BASELINE` is distinct from accepted
`IN_SYNC`; errors, unavailable baseline state, unresolved managed selectors,
and type-filtered scans no longer overwrite site-wide health with a false
clean result. A dependency-free red/green smoke passed (21 assertions) and
relevant contracts passed. Real CiviCRM runtime has not been exercised in
this container. No export/import, schema, or permission semantics changed.

**ML-001 still P0/open.** CiviCRM stores Afform layout source and translations
through distinct mechanisms; the current exported localized API payload does
not independently prove translation equivalence. See
[ML-001 evidence](ML-001-RUNTIME-EVIDENCE.md). Basic development may proceed
but no locale-only false-drift fix has been claimed or implemented.

## Authoritative state

| Item | Current value |
|---|---|
| Protected release baseline | `v1.0.0-beta1` at `5055d6edc58fa3d17c7fd28ab8bc0f74a2e21e2e` |
| Active development line | `0.1.0-alpha68.6.1-core` |
| Next public candidate | `1.0.0-beta2`, only after the gates below pass and release is explicitly approved |
| Product purpose | Portable, Git-reviewable CiviCRM configuration synchronization across DEV, STAGE, PROD, and peer environments |
| Source of truth | Managed YAML for supported configuration; local tables contain rebuildable operational state only |
| Core boundaries | Export, diff, validation, preflight, safe import, and independent final-state verification |

Beta1 must remain reproducible and unchanged. Development continues as numbered alphas. Do not tag, push, publish, or call an alpha Beta2 without explicit approval.

## Frozen safety decisions

- Import always builds a complete non-writing preflight before any write.
- The original full import remains blocked while any blocker is unresolved.
- The implemented **safe reduced plan** lets an administrator explicitly exclude a complete blocked dependency component only when proven safe. It discards the original plan, builds a new scope, and runs a complete fresh preflight. It is never “continue anyway.” Real browser evidence is still pending.
- Exclusion is allowed only when the dependency graph proves the remaining component is closed and safe. If safety cannot be proven, the only action is to fix the configuration and preview again.
- A reduced import never reports **In Sync** while excluded differences remain. It reports a scoped/partial result and lists exclusions.
- Create/update for every included type finishes before any delete-missing phase starts. Any write failure prevents deletion.
- Ambiguous, local-ID-only, sensitive, operational, or unproven provider data cannot gain generic write/delete authority.
- API4 is preferred, but the code must discover capabilities at runtime and fail closed when a CiviCRM/core/contrib version changes the usable contract.
- CRUD availability alone does not prove that an API entity is portable configuration.
- Export must publish atomically or leave the previous YAML snapshot intact. Import must preserve business data, secrets, ignored paths, unrelated YAML, and unselected configuration.

## Mandatory test contract

Every important test must satisfy all eight rules:

1. **Requirement-first** — Write the observable obligation and failure mode before implementation.
2. **Independent oracle** — Expected results cannot be calculated using the same canonicalizer, resolver, classifier, or provider code being tested.
3. **Red/green or mutation proof** — Either demonstrate the test fails against the known defect or deliberately mutate/revert the critical behavior and confirm the test fails.
4. **Public-boundary execution** — Test through the boundary the requirement concerns: service, API4, CLI, HTTP, browser, queue, or filesystem.
5. **Independent final-state assertion** — After import, query CiviCRM directly and inspect YAML/files independently. Do not trust only the extension's returned `ok` value.
6. **Negative and preservation checks** — Prove what must not change: business records, secrets, unrelated YAML, ignored types, and unselected configuration.
7. **Real-runtime confirmation** — Stubs prove local logic only. At least one disposable real CiviCRM test must prove every supported provider capability.
8. **Adversarial review** — Every review asks: “How could this implementation still be broken while these tests remain green?”

Source-string “contract” scripts and scenario-schema validation are architecture lint/document checks, not behavioral proof. They may support a gate but cannot satisfy these rules alone.

## Delivery checklist

Status meanings: **done** = implemented and locally inspectable; **awaiting runtime** = implemented but the required disposable environment evidence has not run; **planned** = approved but not implemented.

### Alpha65 — evidence foundation and continuity

- [x] A65-01 Preserve `v1.0.0-beta1`; move development metadata to `0.1.0-alpha65-core`.
- [x] A65-02 Add this durable decision/checklist document and link it from maintained docs.
- [x] A65-03 Rename source-inspection and scenario-schema scripts as lint/document checks in the primary QA command.
- [x] A65-04 Add a real-CiviCRM OptionValue identity-rename blocker test through `ConfigManager::import()`.
- [x] A65-05 Independently assert database rows, business-record counts, a secret fingerprint, and unrelated YAML remain unchanged.
- [x] A65-06 Make real-CiviCRM plus Playwright QA automatic on pull requests and mandatory before a tagged package job.
- [ ] A65-07 Run fast QA on PHP 7.4, 8.1, and 8.3. **Awaiting CI/runtime.**
- [ ] A65-08 Run the disposable real-CiviCRM suite and retain `import-blocker-safety.json`. **Awaiting Docker runtime.**
- [ ] A65-09 Produce red/mutation evidence for the blocker test by disabling the critical fail-closed branch in a disposable copy, proving failure, restoring it, then proving green. **Awaiting Docker runtime.**
- [ ] A65-10 Run Drupal and WordPress smoke/round-trip tests. **Awaiting project runtimes.**

### Alpha66 — generic provider discovery inventory

- [x] A66-01 Implement deterministic inventory for every registered core/config-hook handler plus installed contributed/custom API4/API3 candidates, without provider collection or YAML reads. **Real-runtime evidence pending.**
- [x] A66-02 Add the provider schema for owner, registration source, API/entity, actions, fields, identity, references, sensitive/runtime fields, admission/capability reasons, and evidence completeness. Unknown metadata remains explicitly empty/partial rather than inferred.
- [x] A66-02a Expose the inventory through admin-only `ConfigManager.providerInventory`; add service/unit contracts and the real-runtime CLI smoke call.
- [x] A66-02b Add an automated red/green mutation harness for the forbidden collection-read path. On 2026-09-03 the harness quoting defect that produced invalid injected PHP was fixed; the exact mutation now applies once and passes PHP syntax. **Behavioral red/green execution remains pending because PHPUnit/vendor dependencies are unavailable in the current container.**
- [x] A66-02c Fixed/core handlers now declare explicit action, identity, reference, sensitive/runtime, and management-capability metadata instead of inheriting `basic`; contributed dynamic-provider metadata remains explicit about its limits. **Supported real-runtime verification remains pending.**
- [x] A66-03 Implemented a deny-by-default metadata admission pipeline: discover → classify → prove portable identity → prove writable projection → prove reference mapping → assign capability. Writable reference fields without explicit semantic mapping fail closed; reviewed adapters remain explicit reviewed integration points. **PHPUnit mutation and disposable real-runtime proof remain pending.**
- [x] A66-04 Support contrib/custom extensions generically through metadata and hooks; duplicate/invalid hook registrations now fail closed without shadowing unrelated/core providers, and rejected registrations remain visible as unavailable provider inventory.
- [ ] A66-05 Cache discovery by extension/core version and invalidate it safely after extension or schema changes. **Bundle 6 now provides guarded read-only STAGE latency measurements; no caching is implemented until a bottleneck and correct invalidation can be proven.**
- [ ] A66-06 Add compatibility fixtures for supported CiviCRM 5.x/6.x targets and representative contrib/custom providers.

### Alpha67 — Settings and inventory UX

- [x] A67-00 Keep one trustworthy browser stack: JavaScript Playwright + axe against the disposable real-CiviCRM runtime. The experimental Playwright-PHP duplicate stack was removed in Alpha67.4 after proving to add host/dependency complexity without independent product evidence.
- [x] A67-01 Replace the long undifferentiated list with searchable groups: Core, Contributed, Custom, Unavailable, and Backup/Monitor-only. Alpha67.5 loads provider metadata asynchronously so the initial Settings render does not wait for full provider inventory.
- [x] A67-02 Keep the heading **What should Configuration Manager manage?** and expose provider-safety evidence/reasons so write capability is not presented as implicit. Broader grouping/search UX remains in A67-01/A67-04-A67-06.
- [x] A67-03 Show per-type mode cards only for valid choices: Manage all, Manage selected, Monitor only, Ignore. **Bundle 4 implemented progressive radio cards backed by the original select and verified them in the user-run 2026-10-20 DDEV targeted browser smoke.**
- [ ] A67-04 Show item counts, Saved Config file counts, selected counts, provider/capability status, dependency summaries, and a clear reason when full management is unavailable. **Bundle 4 adds lazy live available/missing/selected item counts; targeted DDEV browser proof passed for one provider. Broader provider/role validation is pending.**
- [ ] A67-05 Load expensive item inventories only when a card/picker is opened; cache and paginate large providers. **Item pickers were already lazy; Alpha67.5 also moves metadata-rich provider inventory off the initial Settings request. Persistent caching remains deferred until measurement justifies it.**
- [ ] A67-06 Add bulk actions, unsaved-change protection, accessible keyboard/focus behavior, concise help, and responsive layouts. **Bulk actions and unsaved-change protection remain; Bundle 4 added picker focus restoration/Escape/Tab safeguards, and the targeted DDEV browser check passed. Broader keyboard, narrow viewport and non-admin role evidence remains pending.**
- [x] A67-07 Never label a monitor-only/all-ignore/no-baseline state as In Sync. **Implemented and locally regression-tested 2026-10-16; real CiviCRM smoke deferred.**

### Alpha68 — safe reduced import plans and blocker UX

- [x] A68-01 Represent import operations and dependencies as immutable versioned plans with content/scope/active-state fingerprints. **Alpha68.3 persists private reviewed plans with site/scope/provider/implementation/Saved Config/Current CiviCRM fingerprints and reuses the same valid plan across refresh/reconnect.**
- [x] A68-02 Group blockers into dependency components and explain the affected files/types/actions in plain language. **Alpha68.4 groups missing portable dependencies by connected type component and shows affected Saved Config files, configuration types, blocker reasons, and planned dry-run actions. Runtime QA pending.**
- [x] A68-03 Offer **Fix and preview again** for every blocker; offer **Exclude component and build a new preview** only when graph closure is proven safe. **Alpha68.4 keeps the fix path universal and enables exclusion only for a whole component that leaves a non-empty closed remaining scope. Runtime QA pending.**
- [x] A68-04 Require explicit component selection and confirmation; never silently remove dependencies or individual rows. **Alpha68.4 posts only an opaque component ID through the existing confirmation modal; the server recomputes the current component and refuses stale/unsafe IDs. Runtime QA pending.**
- [x] A68-05 Discard the old plan, rebuild from current YAML/active state, and run full validation/preflight again after exclusions. **Alpha68.4 never edits a reviewed plan in place; the UI clears the prior plan and the service rebuilds full validation/preflight from current Saved Config and Current CiviCRM before issuing a new plan ID. Runtime QA pending.**
- [x] A68-06 Bind apply to the exact new plan token/fingerprints; stale or altered plans fail closed. **Alpha68.3 requires the reviewed plan ID across UI/API4/CLI/queue apply paths, rejects tampered/stale plans before write, and keeps existing per-handler conflict checks as a second barrier.**
- [x] A68-07 Report Applied, Blocked, Excluded, and Remaining Difference counts consistently in UI/API4/CLI/queue results. **Alpha68.5 uses one canonical accounting service across synchronous and queued results; successful apply computes Remaining Difference from a fresh post-import Synchronize diff, while reduced-plan exclusions are persisted in the immutable plan. Maintainer DDEV `composer qa:fast` passed with 319 PHPUnit tests / 2,304 assertions and all configured mutation/static gates.**
- [x] A68-08 Fix misleading action labels such as an extension warning saying “not uninstalled” while a card says “Remove from CiviCRM.” **Alpha68.5 now shows `Export to Saved Config` and explicitly says the item remains in Current CiviCRM whenever removal is not proven safe; destructive wording remains only on delete-enabled types.**
- [ ] A68-09 Add browser tests for blocker explanation, unavailable unsafe exclusion, safe component exclusion, stale-plan rejection, and partial-status wording. **Alpha68.6.1 retains the deterministic disposable DDEV fixture and stateful Playwright scenarios for unsafe whole-import exclusion, safe reduced-plan construction, refresh/reconnect, stale-plan invalidation, and canonical reduced-Import outcome labels. The DDEV runners now self-prepare Playwright dependencies and explicitly bootstrap CiviCRM through the discovered `civicrm.settings.php`. Real stateful browser execution is still required; a deliberately induced browser-level partial-write failure remains the only A68-09 scenario not yet represented as a stateful fixture.**


### Alpha68 UI/UX slice — approved 2026-09-04

- [x] Preserve the existing page structure and use progressive disclosure; no dashboard-style redesign.
- [x] Replace primary client-facing YAML/active-database terminology with Saved Config / Current CiviCRM wording.
- [x] Replace awkward difference labels with Not Yet Saved / Not in Current CiviCRM.
- [x] Show total Saved Config count in the existing summary area.
- [x] Keep a persistent Last Export summary on Synchronize after the toast disappears.
- [x] Simplify queued progress wording to parts/items/done language while keeping unknown totals honest and avoiding fake ETA.
- [x] Add per-type Saved Config counts without forcing expensive provider collection during initial page render. Live item/selected counts remain part of A67-04.
- [x] Add persistent Import result summary using the same compact progressive-disclosure pattern; keep only the most recent Export/Import result to avoid UI clutter.
- [ ] Finish structured error/warning remediation UX across UI, CLI, API4, and logs.
- [x] Improve extension discovery visibility: the normal management cards stay focused on configurable types, while Settings now explains additional discovered provider entries in collapsed safety groups. Provider counts no longer imply that every detected API is separately manageable; technical identifiers/reasons stay behind progressive disclosure. **Alpha68.2 adds no provider authority.**
- [x] Correct capability wording so reviewed create/update-only handlers show **Create + update**, fully managed handlers show **Managed**, and no label implies delete authority that the handler has not enabled.
- [x] Replace duplicate **Not Yet Saved** prose with an Export next action and keep removal wording explicitly conditional on proven provider safety.
- [x] Keep Profile Field collision hashes internal: normal Sync/Import/Export cards use semantic Profile/field titles while the underlying Saved Config filename and identity remain unchanged.
- [ ] Complete the safe per-provider CRUD audit, starting with Tags; do not advertise delete until business-data preservation is proven.
- [ ] A68-ML01 Design and implement locale-independent Saved Config canonicalization for multilingual sites. Switching only the active UI/site language must not rewrite equivalent Saved Configs or create false Synchronize drift; genuine translations must remain portable. **Real EN/FR reproducer recorded; implementation deliberately deferred from alpha68.1.**

### Alpha69 — coverage expansion

> Source support for these families landed early in `0.1.0-alpha67.7-core`. This did **not** complete Alpha68 or Alpha69 out of sequence: Alpha68 is now the active milestone, and the Alpha69 items remain open until their runtime/compatibility evidence is satisfied.

- [ ] A69-01 Tags: **source implementation complete; awaiting runtime evidence.** Metadata-driven API4 management uses stable `name` identity and semantic parent-tag references. Create/update is enabled; delete-missing remains disabled. A disposable DEV → target round trip plus entity-tag/business-data preservation proof is still required.
- [ ] A69-02 Profiles/UF Groups and Profile Fields: **source implementation complete; awaiting runtime evidence.** Profiles use stable `name`; Profile Fields now use a reviewed repeated-field identity adapter with semantic Profile/field/location/type qualifiers and label only as an ambiguity tie-breaker; UF Group and Location Type references resolve semantically. Create/update is enabled and delete-missing remains disabled. Real component/version fixtures and independent final-state proof remain required.
- [ ] A69-03 Contact Layouts: **reviewed adapter implemented; awaiting real contrib-version evidence.** Known nested Group/Profile/Custom Group/Relationship Type IDs are converted to semantic references; unknown nested `*_id` values fail closed. Duplicate labels block portability and delete-missing is disabled.
- [ ] A69-04 traditional Reports/Report Instances: **reviewed APIv3 adapter implemented; awaiting runtime evidence.** Portable identity prefers `report_id + name` and uses guarded `report_id + title` only for legacy unnamed instances; saved criteria, permission, group-role, activation, and reservation settings are managed conservatively. Runtime/local IDs and delivery-recipient fields remain outside automatic management; delete-missing is disabled.
- [ ] A69-05 Add provider-specific real-runtime tests for every newly advertised capability, including different local IDs, independent post-import queries/re-export, business-data preservation, and deliberate mutation/red evidence. **Not yet satisfied.**

### Beta2 release gate

- [ ] B2-01 All supported provider capabilities pass disposable real-CiviCRM round trips with independent final-state checks.
- [ ] B2-02 DEV → STAGE test passes using the identical YAML on databases with different local IDs; STAGE re-export is canonically equivalent.
- [ ] B2-03 Drupal, WordPress, Standalone, API4, CLI, queue, filesystem, and browser boundaries pass on the supported matrix.
- [ ] B2-04 Blocker, reduced-plan, partial-failure, rollback/recovery, race/stale-plan, secret, ignored, unselected, and business-data preservation cases pass.
- [ ] B2-05 Every important test has recorded red/mutation evidence and adversarial review.
- [ ] B2-06 Upgrade from Beta1 preserves settings, YAML compatibility, hooks, CLI, and existing managed scope.
- [ ] B2-07 Production runtime ZIP includes locked runtime dependencies and passes install/enable/disable/uninstall/package inspection.
- [ ] B2-08 Documentation, changelog, version, release notes, evidence matrix, and known limitations match observed behavior.
- [ ] B2-09 Explicit human approval to tag and publish `v1.0.0-beta2`.
- [ ] B2-10 Language-independent multilingual regression proves that changing only the active language/locale to any configured language produces zero false drift/rewrites, while a genuine translated-value change is detected, exported, imported on a peer environment, and re-exported canonically. Representative real multilingual fixtures must include more than one locale pair; EN/FR remains only the original reproducer.

**2026-10-08 QA-003 follow-up:** a later DDEV run reached PHPUnit with 319
tests / 2,297 assertions / one failure in `CliInstallerTest` status reporting.
The `bin/civicfg` executable permission is a real precondition and must not be
mocked away. A subsequent DDEV run stopped at source hygiene on six local
`.DS_Store` files. The source ZIP contains no such files. Source hygiene now
allows only *untracked, explicitly Git-ignored* Finder metadata during
`composer qa:fast` in the actual checkout; direct source hygiene stays strict.
All checks retain protection against tracked/source-archive
metadata, unsafe shell/CLI file modes, and other debris. A new disposable
regression script is included in `qa:fast`. PHP syntax, local CLI availability,
source-hygiene boundary fixtures, and available contracts were checked; a fresh
**complete DDEV/CI run is still required to close QA-003**. ML-001 is unchanged.

## Known blocker ledger

**2026-10-08 QA source-package regression:** The latest source ZIP incorrectly
stripped executable flags from 22 originally executable files. This caused the
new `tests/ci/composer-audit.sh: Permission denied` error (exit 126). The
corrected source ZIP restores all modes and its fast QA orders a permission
gate first. The audit-wrapper failure was reproduced and the focused test
passed after restoring modes. Full fresh DDEV/CI verification remains pending.

**2026-10-08 QA note:** The new ML-001 requirement-first test caused the reported
`composer qa:fast` / GitHub CI failure (321 tests, 2,306 assertions, 1 failure).
It has been moved to `tests/pending/ml001/` and exposed as
`composer test:ml001:pending`. On the old DDEV checkout the original path
remained discoverable after the ZIP was extracted over existing files.
`phpunit.xml.dist` now excludes that exact legacy path for overlay safety.
The latest corrected checkout still needs a
DDEV/CI rerun. This is QA classification, **not** a multilingual product fix.


| ID | Evidence | Current handling | Target improvement | Status |
|---|---|---|---|---|
| BLK-001 | OptionValue stable value `3` appears with a changed email-like machine name | Full preflight blocks rename and delete-missing | Real-runtime zero-write proof; later component-aware explanation/exclusion only if safe | Test added; runtime evidence pending |
| UX-001 | Extension warning says it is not automatically uninstalled while preview card says “Remove from CiviCRM” with zero fields | Unsupported removal now renders as `Export to Saved Config` and states that Current CiviCRM is unchanged | Keep destructive wording only for delete-enabled types | Fixed in alpha68.5 |
| BLK-002 | Runtime export produced duplicate path `profiles/fields/summary_overlay__phone.yml` because `profile + field_name` was not unique for repeated UFFields | Export stopped atomically; no live YAML changed | Dedicated semantic Profile Field identity adapter plus regression/runtime proof | Source fix in alpha67.7; DEV rerun pending |
| BLK-003 | Runtime export encountered an unnamed ReportInstance and the strict `report_id + name` rule aborted the whole export | Export stopped atomically; no live YAML changed | Guarded `report_id + title` fallback for legacy unnamed rows; still block missing template/provider or ambiguous fallback | Source fix in alpha67.7; DEV rerun pending |
| UX-002 | Export failures were safe but too opaque for operators (no offending object/source identity or clear remediation) | Bundle 5 adds explicit Import readiness reasons/recovery and rejects ambiguous CLI apply flags; prior duplicate-path diagnostics remain | Standard structured severity/context/cause/remediation across UI, CLI, API, and logs without weakening fail-closed behavior | Partial: new source-level UI/CLI regressions pass; complete API/log harmonization and DDEV browser acceptance pending |
| ML-001 | EN/FR WordPress+CiviCRM reproducer showed FormBuilder Afform title values changing with language context; examples include `Nom du foyer` vs `Household Name` and `Mettre à jour « Information Contact »` vs `Update Information Contact` | Treat language-only FormBuilder drift as unreliable; do not bulk-ignore/import it as a permanent workaround | Locale-independent canonical export/diff plus explicit preservation of genuine translations; real multilingual round-trip and mutation proof before Beta2 | Reproducer red on DDEV/CI 2026-10-08; semantic fix and real-runtime proof pending, required before Beta2 |
| QA-001 | Source-string contracts can stay green while runtime behavior is broken | Kept as architecture lint | Independent behavioral, real-runtime, mutation, and browser gates | In progress |
| CI-001 | Supplied PHP 8.1 workflow failed only because Packagist advisory download returned HTTP 502 | Direct `composer audit` failed on transient service outage | Retry only transport/408/425/429/5xx errors; advisories/unknown errors fail closed | Wrapper implemented and shell-tested |
| CI-002 | `composer qa:fast` failed in `mutation-provider-inventory.sh` with `PHP Parse error: unexpected call_user_func` | Bash ANSI-C quoting stopped interpreting later `\n` escapes after embedded single-quote fragments, so the mutation itself contained literal `\n` text | Build the needle/replacement as literal heredoc strings; require exactly one replacement; syntax-check mutated and restored source before PHPUnit | Harness fixed 2026-09-03; mutation syntax proof passed; behavioral red/green awaits PHPUnit dependencies |

## Evidence ledger

| Evidence | Required command/boundary | Current state |
|---|---|---|
| Fast static/unit matrix | `composer qa:fast` on PHP 7.4/8.1/8.3 | An earlier Alpha68.5 DDEV run passed 319 PHPUnit tests / 2,304 assertions plus configured mutation/static gates. On 2026-10-08 DDEV and GitHub PHP 8.1 both reported 321 tests / 2,306 assertions with one deliberately red ML-001 test. The test has now been separated into an explicit pending suite; **fresh post-change DDEV/CI and the full supported PHP matrix remain required**. |
| Real import blocker | `composer qa:real-runtime` → `tests/ci/artifacts/import-blocker-safety.json` | Implemented; not run |
| Browser UX | `composer qa:browser` and DDEV targeted/stateful wrappers | Targeted user-run DDEV STAGE Playwright passed **3/3** on 2026-10-20 after cache rebuild, covering navigation, Settings mode cards/lazy picker and Import safety text. Full stateful, accessibility, permission-role and cross-version matrix still pending. Earlier blocked-login and runner issues remain historical evidence, not the current targeted result. |
| Mutation proof | Disposable source mutation + real blocker test red, restore + green | Alpha68.5 DDEV reportedly passed configured provider-inventory, provider-admission, reviewed-plan, reduced-Import and Import-accounting mutation proofs. A new full mutation/runtime gate is still required before Beta2; older 2026-09-03 local-container limitations are historical, not the current DDEV state. |
| Cross-environment | Identical DEV YAML imported/re-exported on STAGE with different IDs | Not run |
| Alpha66/67 provider inventory + admission | Unit collection-read trap + admission policy/mutation + `cv api4 ConfigManager.providerInventory` on disposable CiviCRM | Metadata-only admission smoke passes locally. PHPUnit/mutation behavioral proof and real-runtime inventory/admission remain pending because this container has no Composer/vendor or Docker. |
| Composer audit retry | `tests/ci/composer-audit-wrapper-test.sh` | Passed again 2026-09-03: transient recovery, advisory fail-closed, exhausted failure |
| Authoring checks | JSON parse, Bash syntax, `git diff --check` | 2026-09-03: archive SHA-256/integrity matched handoff; `info.xml` is `0.1.0-alpha66-core`; composer/package JSON parsed; all 10 test Bash scripts passed `bash -n`; all 108 project PHP files passed syntax under PHP 8.4. `validate-scenarios.php` could not start because `vendor/autoload.php` is absent. |

Historical Alpha67.5 checkpoint (superseded by the Alpha68.6.1 status above): A66-02c, A66-03, and A66-04 are implemented; Settings now renders scope/capability controls first and loads metadata-rich provider inventory asynchronously into searchable groups. Maintainer evidence from Alpha67.4.2 observed 255 PHPUnit tests / 1,993 assertions green before the final PHPStan hotfix; Alpha67.5 adds request-local scope-option reuse plus provider-browser tests. Full PHPUnit/static-analysis/real-runtime/browser gates must rerun before release promotion.

A66-04 is complete. Alpha67.5 intentionally prioritizes lazy/searchable Settings UX over persistent discovery caching: full provider inventory is no longer required for initial Settings render. Next: finish A67 counts/accessibility/mode-choice polish, add A66-06 supported-version/provider fixtures, then measure discovery cost before deciding whether persistent caching is justified.

### Alpha67.1 QA maintenance evidence — 2026-09-03

- Maintainer-run `composer qa:fast` on buildkit/PHP 8.3.31 passed: 250 PHPUnit tests, 1,976 assertions, provider-inventory mutation proof red/restored-green, provider-admission mutation proof red/restored-green, and static analysis reported no errors.
- Playwright-PHP 1.4.0 + PHPUnit 11.5.56 and browser binaries installed successfully in the original nested harness experiment, but the test was skipped because `CIVICFG_BASE_URL` was missing. This is dependency-install evidence only, not browser validation.
- Alpha67.1 removes the nested-vendor architecture and makes a missing real-site URL a hard failure whenever PHP browser QA is requested.

### Alpha67.2 CLI browser-QA hotfix — 2026-09-03

- Root cause: `qa:browser-php` is a root Composer script, while the nested `tests/browser-php` Composer project has no `qa` namespace; additionally, the pre-Alpha67.1 manual install left a generated nested `vendor/` that Alpha67.1 correctly refused.
- `civicfg qa-browser --base-url URL` now owns manual Playwright-PHP orchestration and delegates to the same external-tooling runner as CI.
- `civicfg qa-browser-clean` is read-only by default and requires `--yes` before deleting only known generated legacy browser-QA artifacts. `qa-browser --clean-legacy` provides an explicit clean-and-run path.
- Passwords remain environment-only through `CIVICRM_ADMIN_PASS`; the CLI rejects `--admin-pass`.
- This is an Alpha67 maintenance hotfix. After its real DEV browser run is green, continue A66-04 generic contributed/custom provider support, then A66-05/A66-06 and the remaining Alpha67 inventory UX.


### Alpha67.3 browser/CLI hotfix — 2026-09-03

- Root cause addressed: manual `tests/browser-php` Composer use created a second vendor tree, root `qa:*` commands were unavailable from that nested project, and browser QA depended on a pre-existing site URL.
- `composer qa:browser-php` now owns its disposable CiviCRM runtime; `composer qa:browser` runs both browser stacks through the same standalone runtime used by GitHub Actions.
- Targeted existing-site testing is explicit and requires `CIVICFG_BASE_URL` plus `CIVICRM_ADMIN_PASS`.
- Browser PHPUnit is fail-closed for skipped/risky/zero-assertion tests.
- CLI installation now prefers a writable directory containing `cv`; `./bin/civicfg cli-install` and `./bin/civicfg cli-doctor` provide deterministic repair/diagnostics when a global launcher is not present.
- Source packaging must exclude `.git`, `__MACOSX`, all vendor/node_modules trees, PHPUnit caches, and generated QA artifacts.


### Alpha67.4 workflow simplification and A66-04 completion — 2026-09-03

- Removed the experimental Playwright-PHP harness, nested QA Composer manifest/lock, browser-PHP runners, and browser-specific production CLI commands.
- `composer qa:browser` is now the single browser entry point: disposable real CiviCRM + JavaScript Playwright/axe. `composer qa:fast` and `composer qa:real-runtime` remain the non-browser gates.
- Maintainer evidence carried forward before this change: 255 PHPUnit tests / 1,993 assertions, both provider mutation proofs, architecture/scenario contracts, source hygiene, and PHPStan all passed; Playwright-PHP failed at browser launch because the DDEV container lacked host browser libraries.
- Completed A66-04 registration safety: core/earlier provider types cannot be shadowed accidentally by later hook registrations; malformed advanced-hook values are rejected without breaking unrelated providers; rejected registrations are surfaced as unavailable provider inventory metadata.
- Next: A66-05 discovery caching, then A66-06 supported CiviCRM/provider fixtures, then the remaining Alpha67 Settings UX before Beta2 gates.

### Alpha67.4.1 QA hotfix — 2026-09-03

- CI exposed two Alpha67.4 test-suite defects, not provider-runtime defects: diagnostics-return tests compared a single expected diagnostic against the diagnostics list, and one branch/checkout still contained the removed `qa-browser-clean` CLI test.
- The diagnostics tests now assert exactly one rejected registration and compare the first list item to the independent expected fields.
- The browser workflow contract now fails if removed `qa-browser*` production CLI commands or `testQaBrowser*` unit tests reappear.
- Targeted DEV JavaScript browser QA remains deliberately simple: run `npm install` once in the checkout, then `npm run test:ui` with the target URL/admin environment.


### Alpha67.4.2 QA hotfix — 2026-09-03

- Maintainer DDEV evidence confirmed the Alpha67.4.1 functional/unit layer green at 255 tests / 1,993 assertions with both provider mutation proofs, browser workflow contract, and source hygiene passing; `qa:fast` then failed only because three obsolete private CLI-test helpers were left unused after browser CLI removal.
- Removed those dead helpers rather than suppressing PHPStan.
- Direct targeted `npm run test:ui` previously failed before test discovery because the full disposable suite unconditionally loaded `ui-fixture-state.json`. The npm entry point now dispatches to a read-only targeted DEV smoke when `CIVICFG_BASE_URL` is explicit and fixture state is absent, while fixture-present disposable QA continues to run the full seeded suite.
- The targeted smoke does not execute fixture-dependent import/watch/cross-site mutation scenarios.

### Alpha67.5 Settings provider browser — 2026-09-03

- Initial Settings rendering no longer calls the metadata-rich `getProviderInventory()` path. Scope cards render from the existing cheap scope/capability path, then provider ownership/safety evidence loads asynchronously through an admin-only JSON endpoint.
- Configuration types are grouped into Core, Contributed, Custom, Backup / monitor-only, and Unavailable, with search and group filtering. Rejected registrations remain visible under Unavailable.
- Existing saved scope modes, dependency warnings, selector/item picker semantics, and write-safety admission remain unchanged. AJAX metadata failure does not broaden capability or silently alter saved scope.
- Persistent discovery caching is deferred until profiling shows it is needed; this avoids making correctness depend on cache invalidation before there is measured value.
