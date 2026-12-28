# Beta2 priorities and evidence gates

**2026-12-28 current checkpoint:** At bdfd82f, guarded DEV/STAGE reviewed translation apply, stale-plan rejection, idempotence, managed export/zero diff, independent fresh-request title lookup in three locales and cleanup passed. Fast QA passed 328 tests / 2,342 assertions; locked audit found no advisories; targeted browser checks passed on both sites. ML-001 remains open for native layout/browser rendering and legacy locale-specific YAML handling. The supported CI/release matrix is not yet certified. See [current status](PROJECT_STATUS.md) and [runtime evidence](ML-001-RUNTIME-EVIDENCE.md); older checkpoints below are historical.

**2026-10-20 ML-001 source-locale work (P0 remains OPEN):** Actual STAGE `Afform.get` switched title values in 77/139 existing forms across `en_US`/`fr_FR`; one layout varied. STAGE negotiates both languages, but its legacy multilingual DB mode is off. The FormBuilder handler now pins export and matching reads to the `en_US` gettext source locale; a red/green handler regression proves stable source-language projection and genuine source-title edit detection. Updated DDEV `qa:fast` and real read-only STAGE proof are pending. TranslationSource/Translation record edits, legacy YAML migration, cross-site import and release matrix remain unresolved; do not close ML-001 or Beta2.



**2026-10-20 ML-001 continuation:** Committed local HEAD `2a24ce3` was
reported green on DDEV full QA. The developer has now enabled multilingual
STAGE settings; a guarded, read-only Afform locale/translation diagnostic
was added (no API write, no stored fixtures), but actual STAGE data and
translation provenance are still unverified. **ML-001 remains mandatory/open**
until locale-only drift disappears without hiding genuine translated edits.
Existing priority order and release approval requirements remain unchanged.


**2026-10-20 evidence checkpoint (approved priorities unchanged):** User-run DDEV STAGE guarded Bundle 3 contributed-provider CRUD/cleanup PASS and targeted Bundle 4 browser 3/3 PASS. Bundle 5 operator error/CLI UX is implemented in the current uncommitted patch with dependency-free regressions; Bundle 6 contains read-only profiling instrumentation only, not a discovery-cache implementation or proven optimization. Bundle 5/6 updated DDEV QA passed functional/static checks up to PHPCS (four missing parameter-doc entries; fixed in the latest follow-up, DDEV rerun pending). The Bundle 6 STAGE read-only benchmark passed: 192 inventory providers, 27.176 ms median and 366.372 ms maximum across three samples. This is not sufficient evidence for a persistent cache or its invalidation correctness. ML-001, A69-05 cross-site independent-ID proof and mandatory release gates remain open.

**Approved task priority order:** 2026-10-08 (user-confirmed). **Development baseline:**
`0.1.0-alpha68.6.1-core`. **Protected release:** `v1.0.0-beta1` at
`5055d6edc58fa3d17c7fd28ab8bc0f74a2e21e2e`.

**Release target:** `v1.0.0-beta2`, only after every mandatory gate below is
actually verified and the user explicitly authorizes tagging and publication.
The approved **priority order is not a release approval**.

**2026-10-20 current evidence update (retains approved priorities):** Bundle 2
passed disposable DDEV STAGE CRUD. The latest user-reported DDEV `qa:fast`
passed 321 PHPUnit tests / 2,326 assertions, PHPCS, PHPStan, compatibility
scans and audit at local commit `dc3baf2`. The subsequent uncommitted Bundle 3
STAGE CRUD script and Bundle 4 Settings UX enhancements have source-only tests
but **no updated full DDEV/browser/STAGE certification yet**. QA-003 still
requires the supported runtime/CI matrix, A69-05 still requires cross-site
portable identity proof, A67-04/06 still needs accessible browser evidence,
and ML-001 remains open. Historical diagnostic sections below are preserved.

## Approved order (authoritative)

| Order | ID | Priority | Scope and current state | Gate / evidence required |
|---:|---|---|---|---|
| 1 | **QA-003** | **P0, required** | Source modes and legacy ML-001 discovery corrected. Later DDEV exposed CLI availability (319 tests, 2,297 assertions, one failure) and ignored `.DS_Store` metadata (six files). New source-hygiene classification and test are locally verified; **full DDEV/CI rerun pending**. | `composer qa:fast` passes on the supported PHP matrix; executable CLI availability is proven in DDEV; `composer test:source-hygiene-behavior` passes; separate `composer test:ml001:pending` retains the known ML-001 reproducer. |
| 2 | **ML-001** | **P0, required** | Multilingual Afform/FormBuilder false drift. Reproduced; semantic fix **not implemented**. | Locale-only switch gives zero false differences/rewrites, genuine translated edits are detected, multiple locales, real API4 round trip, independent oracle. |
| 3 | **A69-05** | **P0, required** | Certify a selected, limited provider set. Runtime create/update/delete permission is **not yet established**. | Disposable real-CiviCRM different-ID round trips, independent final-state checks, preservation of business data; deletion certified separately. |
| 4 | **B2-02/03** | **P0, required** | Cross-environment and API/CLI/queue parity; final real-runtime matrix **pending**. | Same Saved Config DEV to STAGE, canonical re-export, and consistent UI/API4/CLI/queue accounting on Drupal/WordPress/Standalone as supported. |
| 5 | **A67-04/06** | **P0, optional** | Remaining interface counts, selection/keyboard/focus/accessibility polish; **partially implemented**. | UX tests and observed accessible interaction; optional work must not block the P0 required tasks. |
| 6 | **A68-09** | **P1, required** | Playwright and stateful Import-safety proof; Drupal login + settings-discovery harness issues, partial-write scenario **open**. | Targeted/stateful browser tests, safe/unsafe exclusions, stale review plans, partial accounting, deliberately induced failure without later deletion. |
| 7 | **B2-04/05** | **P1, required** | Adversarial safety cases; final evidence **pending**. | Race/stale-plan, blocker, rollback/recovery, secrets, ignored/unselected scope, preservation and mutation-red evidence. |
| 8 | **B2-06/07** | **P1, required** | Upgrade, compatibility and installable runtime ZIP; release packaging gate **pending**. | Beta1 upgrade, documented PHP/CiviCRM matrix, install/enable/disable/uninstall, production ZIP with locked dependencies and SHA256. |
| 9 | **B2-08/09** | **P1, required** | Final documentation and release-candidate review; **pending**. | Full evidence ledger, manual demo, consistent docs/version/release notes, user authorization before tag/publish. |
| 10 | **UX-002** | **P1, optional** | Consistent warnings, structured errors and operator remediation across UI/API4/CLI/logs; **partial**. | Actionable language and preserved fail-closed behavior, without blocking required release work. |
| 11 | **Phase 2** | **P1, optional** | Additional provider/feature expansion; **not part of committed Beta2 scope**. | P1 permits *planning/scoping* before Beta2; implementing new Phase 2 capabilities still requires separate scope approval and must not weaken/delay mandatory gates. |

The numbers in this table represent the user's selected order, **not** completion
percentages. P0 is first for scheduling; P1 is the next group. Optional P0/P1
entries must never consume the time needed for mandatory Beta2 gates.
Every mandatory task remains a release blocker independent of priority.

## QA-003 diagnosis: why the old test still failed

On 2026-10-08 the user's DDEV run again reported **321 tests, 2,306 assertions,
one failure** at `tests/phpunit/Unit/MultilingualAfformCanonicalizationTest.php:25`.
Earlier GitHub Actions on PHP 8.1 showed the same red test. The previous
source ZIP moved that intentionally failing regression into
`tests/pending/ml001/` but extraction *over* an older extension does not delete
old files. The old PHPUnit-discoverable file was therefore left in place.

**Corrective source change:** `phpunit.xml.dist` now explicitly excludes only the
obsolete path `tests/phpunit/Unit/MultilingualAfformCanonicalizationTest.php`.
The current `tests/pending/ml001/MultilingualAfformCanonicalizationTest.php`
remains an explicit requirement-first reproduction via:

```bash
composer qa:fast
composer test:ml001:pending     # Expected to fail until the real ML-001 fix
```

For clean migration, inspect current `git status --short`, then move the
**exact obsolete file** out of the PHPUnit-discovery directory (keep a backup
if it is locally modified). Do not delete other tests or unrelated files. The
exact-path XML exclusion also protects **overlay installs** where the file
remains on disk. Verify `phpunit --configuration phpunit.xml.dist --list-tests`
no longer discovers this class. The failing reproducer remains a **known open
product bug**, not something to be disabled or declared fixed.

A source-level overlay simulation confirmed the old file survives ZIP overlay;
**post-change DDEV PHPUnit, complete Composer QA, and GitHub CI remain unverified**
until run against the corrected files in those environments.

## 2026-10-08 QA-003 source ZIP executable-mode regression

The previous source ZIP was created from a tree that had lost its Unix
executable bits. Relative to the original Alpha68.6.1 source archive, **22
executable scripts** changed from `0755` to `0644`, including
`tests/ci/composer-audit.sh` and `bin/civicfg`. Overlay extraction therefore
changed their Git file modes and the Composer audit-wrapper test stopped at
`Permission denied` (exit 126). This is a package-building defect, not an
application logic defect or an upstream Composer advisory failure.

The corrected source archive stores the original Unix mode for all 22 scripts.
`tests/ci/source-hygiene.sh` now checks executable modes and runs first in
`composer qa:fast`; `scripts/build-release.sh` rejects a non-executable CLI.
Locally, the exact audit-wrapper command failed with exit 126 before correcting
permissions and passed afterwards, including negative security-advisory tests.
**A fresh full DDEV/CI run is still required to close QA-003.** Do not use
success of that QA pipeline to mark ML-001 as fixed.

## QA-003 later DDEV failures: CLI availability and local Finder metadata

A later DDEV `composer qa:fast` passed syntax/contracts/audit wrapper but the
unit suite reported **319 tests, 2,297 assertions, one failure** for CLI
availability. `CliInstaller::status()` is correct to reject a missing or
non-executable `bin/civicfg`; the corrected source ZIP preserves mode `0755`.
The assertion now states the exact file, existence, and executable state.
No product behavior is bypassed to turn this test green.

The next DDEV runs stopped earlier because the working tree contained six
macOS `.DS_Store` files. Re-extracting a ZIP over an existing checkout cannot
remove those files. Source hygiene now treats only untracked, Git-ignored Finder
files in the extension Git checkout or a containing parent Git worktree as
local metadata (non-blocking,
non-deleting) **only in `composer qa:fast`**. Strict direct source hygiene,
tracked/unignored debris, extracted source ZIPs containing
`.DS_Store`, `__MACOSX`, and lost executable modes remain hard errors.
A new disposable test in the normal QA sequence verifies the classification.
The production release builder still rejects shipped Finder metadata.

**Evidence:** local direct CLI status probe, source-hygiene positive/negative
fixtures, audit wrapper, and architecture/lifecycle contracts passed. The
complete DDEV/CI suite and actual installation/browser workflows remain
unverified. QA-003 cannot be closed on source checks alone.

## Non-negotiable safety and release boundaries

- No broad ignore of `title`/`label`, hard-coded language dictionary, or inferred
  translation equivalence. A real translated edit must remain observable.
- No `Continue anyway` Import bypass. Safe exclusion requires a fresh reduced
  plan, complete preflight, and independent post-apply verification.
- An unproven provider stays review/export/compare only. Delete authorization
  requires separate runtime and business-data preservation evidence.
- Keep Synchronize / Import / Export / Settings, the approved client-friendly
  terminology, and incremental UX (not a dashboard redesign).
- Do not commit, push, switch Git branches, tag, publish, deploy, or mutate PROD
  without explicit user authorization.
- Do not publish a source-only ZIP as an installable release. No Beta2 claim
  from unit/static tests without complete runtime/browser/upgrade evidence.

## Documentation maintenance on every subsequent implementation batch

1. Keep this file as the **authoritative, user-approved** order and evidence
   ledger. Change this order only with a later explicit user decision.
2. Reconcile [`PROJECT_STATUS.md`](PROJECT_STATUS.md), [`ROADMAP.md`](ROADMAP.md),
   [`IMPLEMENTATION_PLAN.md`](IMPLEMENTATION_PLAN.md), and the affected active
   engineering/QA documents in the same implementation batch.
3. Update [`../CHANGELOG.md`](../CHANGELOG.md) for completed implementation,
   evidence and important corrections; never describe plans as shipped code.
4. Update affected current behavior guides: [`../README.md`](../README.md),
   [`TESTING.md`](TESTING.md), [`QA_AUTOMATION.md`](QA_AUTOMATION.md),
   [`ARCHITECTURE.md`](ARCHITECTURE.md), [`CLI.md`](CLI.md),
   [`DETAILED_REFERENCE.md`](DETAILED_REFERENCE.md), and any others whose
   instructions or facts actually change.
5. Keep [`RELEASE_AND_UPGRADE_POLICY.md`](RELEASE_AND_UPGRADE_POLICY.md) and
   future release notes aligned with gates and evidence, **but preserve
   historical version-specific release notes unchanged**.
6. Record commands actually run, pass/fail counts, and remaining unverified
   runtime boundaries. Verify that all relative doc links resolve and that
   version-specific history is not accidentally rewritten.
