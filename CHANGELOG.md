# Changelog — phlix-plugin-volcanic-ember-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]

### S-themes-09 — test.yml checkout refs pinned to full SHAs (2026-12-10)

The two `actions/checkout` refs in .github/workflows/test.yml floated on the
mutable `@v7` tag; both now carry the estate canonical full-SHA pin
`3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1`, matching the six sibling
theme repos already pinned. Zero behavior change; workflow-only diff.

## [1.0.0] — 2026-08-07 (`0b572fb`), tagged 2026-11-02

### Added
- Initial release: Volcanic Ember theme plugin (`0b572fb`, 2026-08-07), built on the estate's
  reference `ui-theme` plugin shape (`ThemeSourceInterface`).
- The annotated `v1.0.0` tag was cut in the 2026-11-02 estate theme-tag wave,
  peeling to `8a9ea54` (repo tip at tag time, 2026-10-30). The phlix-plugins catalog
  release entry tracks that tag; everything between `0b572fb` and the tag is
  recorded in the git log.
