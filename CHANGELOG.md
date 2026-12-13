# Changelog — phlix-plugin-volcanic-ember-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]
### S-themes-08 — unified family contrast template on the seven shipped grounds (landed 2026-12-04; forward-recorded 2026-12-12)

Forward record: this landed at commits `3371cc3` (tests/TokenContrastTest.php,
+320/−229) and `c1b1d24` (fix1, +20/−8) on 2026-12-04 with no CHANGELOG entry at the
time. The family changelog-bank tree `reviews/exec/changelog-bank/phlix-themes/` was
destroyed by the 2026-12-08 `reviews/` wipe, so the rows below are derived from the
landed commits and their diffs on disk. Verbatim history honored: this is a new dated
entry; nothing earlier is rewritten.

Test-only: unified this twin on the family contrast template. The header now states the
truth — the former "ported from the family reference" provenance comments were untrue
(each file had in fact drifted into four faint-law generations and two ring shapes); the
template body IS the family law, generated from the arctic-shape canonical body. The law
set binds WCAG AA on the seven shipped grounds — the raw elevation stack (--bg,
--surface, --surface-2, --surface-3), the two glass layers composited source-over the page
background (--surface-glass, --surface-glass-strong) and the input fill (--surface at 0.8
alpha over --bg) — iterating every theme in providedThemes() via foreach (indexing
removed) and pinning the per-theme token census with assertCount (TOKEN_COUNTS, this
palette 28). Renamed AA_UI_COMPONENT_RATIO to NON_TEXT_RATIO and added INPUT_SURFACE_ALPHA;
unified the faint-tier law (AA on the full graded+composited ground set AND strictly dimmer
than --text-subtle), the body/accent-foreground law, and the ring law. Carved-out pairs
moved to a stated-not-pinned table with an anti-vacuity floor pin (this palette:
--text-faint on --surface-3 at 4.16) — a value lift that would make a pair pass reddens the
exclusion test and forces the carve-out to be re-decided instead of silently kept. Added
the reconciliation line naming phlix-tokens src/css/colors.css and phlix-ui
src/tokens/contrast.test.ts as third authorities (this file is the PHP-side twin). This
palette is the family's strictest ring case: it carries the FULL cross-adjacency law —
every painted focus state clearing 3:1 against every adjacent ground, composited as
painted — alongside the same-ground law, with NO ring carve-out disclosure, because the
0.70 accent-ring alpha measures 3.16 worst-adjacency / 3.54 same-ground (src docblock;
the 0.60 the review suggested measures 2.54 worst-adjacency and was rejected on that
measurement). That adjacency method itself predates this fold — it landed 2026-10-29 at
`027a773` (accent-ring alpha 0.50 to 0.70, [M-THEME-VOLCANIC-EMBER-04]) — and S-themes-08
brought it under the unified template body and stamping rather than introducing it. Zero
token-value moves (the alpha lift was the earlier committed change; colors are owner-gated
and none changed here).

#### fix1 — [S-themes-08-r1] MAJOR cure (`c1b1d24`, test-file docblock wording only)

Re-scoped the carve-out justification to truth: a STATED_NOT_PINNED row is either a ground
the ui does not paint that ink on, or the PAINTED command-palette placeholder pair
(--text-faint on --surface-2, rendered by phlix-ui src/components/CommandPalette.vue)
carried KNOWINGLY SUB-AA at an owner-frozen value — debt pending the owner-side token lift
— never a claim that nothing renders it. This palette ships no --surface-2 faint row, so no
inline painted-pair mark exists here; its single carve-out (--surface-3, a ground the ui
does not paint that tier on) keeps its original justification. Zero token-value moves, zero
src hunks, zero assertion churn; the anti-vacuity pin still reddens if a future owner lift
ever clears the pair. The corrected wording is identical within the ten table-bearing
TokenContrastTest.php headers. The [S-themes-08-r2] round landed no commits in this repo
(bank-prose only; the family landing state remained the fix1 shas).

### S-themes-22 — WCAG 1.4.11 boundary law bound as hairline debt (landed 2026-12-04; forward-recorded 2026-12-12)

Boundary (non-text) contrast fold for card S-themes-22 / finding phlix-themes-031 (Low):
1.4.11's 3:1 floor for the painted boundary roles is bound as law WITHOUT any token value
move — palette value lifts are owner-gated (themes-03 posture) — so the measured hairline
posture is pinned as explicit debt with a drift tripwire. Commits `1ee3c5d` (README.md +22,
src/VolcanicEmberPlugin.php +13/−1, tests/TokenContrastTest.php +127) and `f0a0f6e` (fix1,
README +2/−2, test +35/−5).

tests/TokenContrastTest.php gains BOUNDARY_ROLES (--border, --border-strong) and
BOUNDARY_DEBT, the per-theme/per-ground measured hairline table (14 rows at 2dp: this
palette's --border #2a1814 sits 1.05..1.19:1 and --border-strong #3a2220 1.10..1.37:1
against the seven grounds, every pair reproducing the template's own contrast math), plus
three methods — testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt (each pair
either meets 3:1 or its documented ratio holds within ±0.02; a lift that clears a floor
reddens the row and forces its retirement into positive law; both branches assert, so the
law is never vacuous), testTheBorderTiersFormAStrictLuminanceRamp (--border-subtle <
--border < --border-strong strictly by relative luminance; --border-subtle #1a0e0c is
inner-separator decoration, excluded from the ratio law and pinned only by the ramp) and
testColorBorderMirrorsTheBorderRole (the legacy --color-border alias must keep carrying the
exact hex the boundary law grades, so a host reading the old name cannot drift). src gains
the matching hairline-posture docblock over the border group — the bare warm-brown comment
is replaced by the law pointer (+13/−1); zero hex moves. README.md gains the "Boundary
contrast posture [S-themes-22]" section — border hexes, measured ranges, and the
where-the-host-paints-it pointer: phlix-ui sets var(--border) panel/control rules and
var(--border-strong) card/menu outlines while its static contrast lock
src/tokens/contrast.test.ts designates --border* decorative and grades no boundary ratio,
so the theme-side twin owns that floor.

#### fix1 — [S-themes-22-r1] (`f0a0f6e`)

MINOR-1: the README boundary section cited a stale phlix-ui count (77 seats across 55
files); re-measured at cure time on phlix-ui origin/master f07d5abb23f6 to 68 seats across
49 files, with the figure and measurement sha stated inline. MINOR-2: carrier-added sprintf
lines in tests/TokenContrastTest.php exceeded 120 chars; wrapped into multi-line sprintf
with the format literal split on a midpoint space (byte-identical when concatenated) —
assertion semantics and numbers untouched. Pre-existing >120 lines (the INFO-1 family)
deliberately left for their owning step. Zero token-value moves; zero new wire surface; the
owner lift path is BOUNDARY_DEBT retirement, already wired.

### S-themes-19 — Dead-alias law, README palette drift guard, lifecycle standard (2026-12-10)

Family test laws ported per S-themes-19. (1) Dead colour-alias law — shipped
payloads must never set the ten alias tokens no shipped SPA rule reads (S228
origin; the S-themes-11 re-census of 2026-12-02 at phlix-ui 14eb7ca8 split the
original thirteen into ten dead and three re-livened; finding phlix-themes-024).
Repos whose suites already carry an equivalent or broader law (sample's
thirteen-name list, obsidian-flame's exact-set alias pin) keep it. (2) A
README-to-payload palette drift guard now re-checks every table and bullet hex
citation in this README against providedThemes(), with theme-id and alias arms
and an anti-vacuity floor pin (finding phlix-themes-025). (3) Lifecycle
standard — subscribedEvents() is pinned with a strict empty-array comparison,
and the remaining always-true assertion sites were replaced with real
postconditions (zero-container-interaction doubles plus state pins). Test-only;
zero token-value moves (colour values are owner-gated).


### S-themes-09 — test.yml checkout refs pinned to full SHAs (2026-12-10)

The two `actions/checkout` refs in .github/workflows/test.yml floated on the
mutable `@v7` tag; both now carry the estate canonical full-SHA pin
`3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1`, matching the six sibling
theme repos already pinned. Zero behavior change; workflow-only diff.

### S-themes-01 — re-derive --text-faint to AA-bound ink (5 theme repos)

Per-repo landed shas (pushed origin/master, first-attempt ff):
- phlix-plugin-arctic-jade-theme  d7517a8e49fe69323d6228056a37861255c15e5e  (#2a4543 -> #6a8b85; AA 5.36/5.02/4.55 bg/surf/s2, 4.93 modal composite)
- phlix-plugin-volcanic-ember-theme b9aea13779591fde34e9eb73c8ecb621ee8851b1 (#5a4a48 -> #917d78; 5.15/4.89/4.57, 4.83; WEB-A11Y R-002: src ramp figure 'faint 2.39' -> 'faint 5.15')
- phlix-plugin-phantom-mint-theme 68d2a4cc915af18176fd6f9681f93e2550d91f4c  (#374a47 -> #6f8680; 5.18/4.91/4.55, 4.84; midnight-parity KNOWN LIMITATION block retired as cured)
- phlix-plugin-spectral-dusk-theme cae1221e55e17c1d873ce5d99d605fb75dea5bcf  (#4a3d5c -> #837897; 4.97/4.81/4.58, 4.77; faint W-min157 limitation retired; accent-ring W-min157 block untouched, owner-gated)
- phlix-plugin-emerald-abyss-theme 3f9950ded95840735f39e8440373ba47e3358486 (#3a574a -> #62937d; 5.52/5.15/4.57, 5.04; house-exempt prose retired, AA law bound)

Roster truth: the step locks cite 'phlix-themes/census-roster' and
'phlix-themes/README.md' — NO phlix-themes repo exists on disk (ls: 11 theme
repos, none named phlix-themes; find '*roster*' zero hits). No central roster
or figure existed to rotate; README work was done per-repo (palette-table
faint rows updated in all 5). Reported honestly per brief.

Gates (all green): TokenContrastTest targeted + full suite per repo
(S440 SecurityAuditCheckTest green UNMODIFIED), phpstan level 9 [OK] x5,
phpcs PSR12 rc=0 x5, php -l clean. Old hexes survive only inside the
intentional 'The old #…' docblock lines; 'deliberately NOT in the set'
zero hits. Zero new wire codes, no composer, CHANGELOG untouched (bank row here).


#### Cure note — fix1 (2026-12-04, verdict-bound S-themes-01-r1.md 0C/5M/0min/4i)
Five MAJORS (same class) cured by src-only evidence-line rewrite in all five
repos; token values, tests and README rows UNMOVED (r1 duties 1-5/7-9 PASS).
Fix1 shas (pushed origin/master, first-attempt ff):
- arctic-jade 461a76cf107eece042fbb0eef2f04cc9b18873ef
- volcanic-ember 29d2a4b32377729ec0872c8009299945837f843b
- phantom-mint 170220c2f8712f1d8f9360c35baf9951cc27910d
- spectral-dusk b3043e9f0d95123436c68c66cf5e0527c0035410
- emerald-abyss e4bcab1c8cdef936aea36ddfcdd6851f5f36fbd6
Evidence corrected to the LIVE ui painters verified on phlix-ui disk
(origin f07d5abb2): CommandPalette.vue :390-391 .phlix-cmdk__input::placeholder
on the var(--surface-2) panel (real surface-2 defect, genuinely cured) +
IndexRail.vue:107 .is-empty ink; --surface/opaque --surface-2/modal-composite
test pins reframed as DEFENSIVE coverage pending the ui law-sync (ui
src/tokens/contrast.test.ts:35 still declares --text-faint WCAG-exempt/NOT
tested — ui-side law-sync handed to the closeout/owner reel). Phantom-mint's
'family-correct value' claim tempered to estate-consistent choice pending that
sync (r1 compounded major). INFO-1 cured: modal-composite prose restated to
each repo's own test formula figure (AR 4.94, VO 4.84, MI 4.84 exact-kept,
SP 4.76, EM 5.06); AR old-tier claim tightened to measured 1.93.
INFO-2 disclosure: the r1 carrier commits' bodies carry the volcanic-only
parenthetical in all five (copy-paste artifact; history, not amended).
INFO-3: Co-Authored-By trailer on all commits (program law). INFO-4: the
phlix-themes/census-roster + README nonexistent-path deviation above stands
honest. Gates fix1: TokenContrast targeted rc=0 x5, full suites rc=0 x5
(arctic 49T/505A/1S baseline held, guard UNMODIFIED), phpstan L9 [OK] x5,
phpcs PSR12 rc=0 x5, php -l x5, porcelain 1 (src only) pre-commit x5.

*Fold provenance (2026-12-11, plate row 10): this family-wide bank row
(reviews/exec/changelog-bank/phlix-themes/S-themes-01.md) was folded VERBATIM
into all five theme repos it names, at the sorted fold position (only heading
levels shifted). The bank tree was destroyed in the 2026-12-08 reviews/ wipe;
the row was recovered from session-store echoes of its own pre-wipe write and
reads. Companion row S-themes-01b.md CLOSED honest-zero — it carries no
CHANGELOG-bound lines ("fold owner should take the family bullets from
S-themes-01.md only").*

## [1.0.0] — 2026-08-07 (`0b572fb`), tagged 2026-11-02

### Added
- Initial release: Volcanic Ember theme plugin (`0b572fb`, 2026-08-07), built on the estate's
  reference `ui-theme` plugin shape (`ThemeSourceInterface`).
- The annotated `v1.0.0` tag was cut in the 2026-11-02 estate theme-tag wave,
  peeling to `8a9ea54` (repo tip at tag time, 2026-10-30). The phlix-plugins catalog
  release entry tracks that tag; everything between `0b572fb` and the tag is
  recorded in the git log.
