# Volcanic Ember Theme Plugin

A dark UI theme for Phlix, built on the midnight base. Its warm ember-orange accents over deep volcanic blacks evoke lava and glowing coals.

## Requirements

- PHP 8.3+
- Phlix server 0.44.0 or higher

## Installation

### The supported route: the plugin catalog

The Phlix server installs plugins from a **catalog** (`plugins.json`). A catalog
entry pins an exact commit (`ref`) and the sha256 of that commit's tarball
(`artifactSha256`), and the server verifies those bytes before it extracts
anything. Without a pin, `PluginLoader::install()` refuses outright — that is a
deliberate default-deny, not a bug to work around.

**Admin UI** — *Admin → Plugins* (`/app/admin/plugins`), find **Volcanic Ember
Theme** (the card title is catalog-derived from the repo name; this repo ships
the theme as *Volcanic Ember*, which is what the Appearance gallery shows),
press **Install**, then flip its switch to **enable** it.

**CLI** — from the server root, pass the **repository URL**, not the plugin
name (the URL is what gets rewritten to the pinned tarball):

```bash
php bin/phlix plugin:install https://github.com/detain/phlix-plugin-volcanic-ember-theme
php bin/phlix plugin:enable  phlix-plugin-volcanic-ember-theme
```

While iterating on a local fork (no catalog entry yet), build an archive and
install it over `file://`, which is exempt from the pin requirement because the
bytes are already yours:

```bash
tar --exclude=vendor --exclude=.git -czf /tmp/volcanic-ember.tar.gz phlix-plugin-volcanic-ember-theme/
php bin/phlix plugin:install file:///tmp/volcanic-ember.tar.gz
php bin/phlix plugin:enable  phlix-plugin-volcanic-ember-theme
```

### What does **not** work

`composer require detain/phlix-plugin-volcanic-ember-theme` into the server, or
cloning this repository into the plugins directory, does not register anything —
the plugin loader installs catalog-pinned archives or local tarballs, never an
ambient vendor checkout or a bare directory.

### Install, enable, and selection are three different acts

Installing downloads and stages the plugin. **Enabling** it is what registers
the theme: `PluginLoader::enable()` finds the `ThemeSourceInterface` on the
entry class and contributes the `volcanic-ember` theme id. Choosing the theme is
a **per-user preference**, not an admin action — each user picks *Volcanic
Ember* under **Settings → Appearance**. None of the three steps implies the
next.

## Theme Tokens

### Color Palette

| Token | Hex | Usage |
|-------|-----|-------|
| `--accent` | `#ff6b4a` | Primary ember accent |
| `--accent-hover` | `#ff8a70` | Hover state |
| `--accent-active` | `#e75a3b` | Active/pressed state |
| `--accent-soft` | `rgba(255, 107, 74, 0.14)` | Soft accent background |
| `--accent-ring` | `rgba(255, 107, 74, 0.70)` | Focus rings |
| `--accent-text` | `#ff6b4a` | Ember orange AS foreground text/icon — AA (≥4.5:1) on the dark surfaces |

### Background Stack

| Token | Hex | Usage |
|-------|-----|-------|
| `--bg` | `#0d0705` | Page background |
| `--surface` | `#1a0d0a` | Card/panel background |
| `--surface-2` | `#261310` | Elevated surface |
| `--surface-3` | `#331a14` | Highest elevation |
| `--surface-glass` | `rgba(30, 12, 10, 0.62)` | Glass panel background |
| `--surface-glass-strong` | `rgba(15, 5, 3, 0.82)` | Strong glass panel background |

### Text Ramp

| Token | Hex | Usage |
|-------|-----|-------|
| `--text` | `#f0e6e4` | Primary text (warm off-white) |
| `--text-muted` | `#c4a8a4` | Secondary text |
| `--text-subtle` | `#9d8987` | Tertiary text |
| `--text-faint` | `#917d78` | Hint/placeholder ink - AA-bound on painted grounds (5.15:1 on --bg) |
| `--text-on-accent` | `#0a0605` | Dark ink painted ON accent fills (buttons, badges) — distinct role from `--accent-text` |

### Borders

| Token | Hex | Usage |
|-------|-----|-------|
| `--border` | `#2a1814` | Default border |
| `--border-subtle` | `#1a0e0c` | Subtle border |
| `--border-strong` | `#3a2220` | Strong/emphasis border |

### Boundary contrast posture [S-themes-22]

Measured against the seven graded surfaces
`tests/TokenContrastTest.php` grades (the elevation stack, both composited
glass layers, and the input fill), the graded boundary tiers are
`--border` `#2a1814` at 1.05..1.19:1 and `--border-strong` `#3a2220` at 1.10..1.37:1;
`--border-subtle` `#1a0e0c` is inner-separator decoration, pinned only by
the luminance-ramp law. These are decorative hairlines — below WCAG
1.4.11's 3:1 non-text floor on every ground — and deliberately so until
the owner rules on a boundary lift; no shipped hex moves here.

Where the host paints it: phlix-ui sets `var(--border)` panel and control
rules and `var(--border-strong)` card and menu outlines (68
`var(--border-strong)` seats across 49 files, measured at phlix-ui f07d5abb23f6, e.g. `MediaCard.vue`,
`UserMenu.vue`, `AuthCard.vue`), while its static contrast lock
`src/tokens/contrast.test.ts` designates `--border*` decorative and grades
no boundary ratio. The theme-side twin carries the duty: every sub-floor
pair is pinned as measured `BOUNDARY_DEBT`, and a `--border-strong` lift
that clears 3:1 reddens that debt law, forcing each row's retirement into
positive law. The luminance ramp subtle < border < strong stays strict
either way.

### Atmosphere

| Token | Value | Usage |
|-------|-------|-------|
| `--ambient` | `rgba(255, 107, 74, 0.12)` | Ambient glow effect |
| `--vignette` | `rgba(0, 0, 0, 0.5)` | Vignette overlay |
| `--grain-opacity` | `0.035` | Film grain effect |

### Legacy Aliases (SPA compatibility)

| Token | Value | Mirrors |
|-------|-------|---------|
| `--color-bg` | `#0d0705` | `--bg` |
| `--color-surface` | `#1a0d0a` | `--surface` |
| `--color-text` | `#f0e6e4` | `--text` |
| `--color-text-muted` | `#c4a8a4` | `--text-muted` |
| `--color-border` | `#2a1814` | `--border` |

The web SPA's stylesheet still reads these older `--color-*` names, so the
theme ships them as literal duplicates of the canonical tokens' values. New
code should target the canonical names in the tables above. Each alias must
stay exactly equal to its canonical token — `tests/VolcanicEmberPluginTest.php`
pins every pair, so editing a canonical value means editing its alias in the
same commit or the suite goes red.

## Development

```bash
composer install
```

Run the test suite. `phpunit.xml` bootstraps `tests/bootstrap.php`, which loads the `dev-stubs/` interfaces when the host's `Phlix\Shared\Plugin\LifecycleInterface` and `Phlix\Theming\ThemeSourceInterface` are absent:

```bash
vendor/bin/phpunit --colors=always
```

Static analysis and coding standards. Both scripts pass the config file explicitly so `phpstan.neon` picks up `dev-stubs/` via `scanDirectories` and analyses `scripts/`, and `phpcs.xml` checks `src`, `tests`, `dev-stubs`, and `scripts` (the S440 gate script's executable layout is its contract, so two structurally-unsatisfiable warnings — PSR-1 side effects and the 120-char advisory line — are scoped off for `scripts/` only):

```bash
composer phpstan
composer phpcs
```

`.github/workflows/test.yml` runs all three on PHP `8.3`, `8.4` and `8.5`, and — from the `8.3` leg only — uploads the `coverage.xml` Cobertura report to Codacy. That upload step is `continue-on-error: true`: coverage reporting is best-effort and can never redden the suite (for example, a missing Codacy token degrades silently by design).

## License

MIT License - see [LICENSE](LICENSE) for details.
