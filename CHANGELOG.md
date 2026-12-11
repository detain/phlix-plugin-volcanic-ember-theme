# Changelog — phlix-plugin-volcanic-ember-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]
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
