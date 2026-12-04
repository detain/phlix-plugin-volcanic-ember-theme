<?php

/**
 * Phlix Volcanic Ember theme plugin.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\VolcanicEmber;

use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use Psr\Container\ContainerInterface;

/**
 * Volcanic Ember theme plugin for Phlix.
 *
 * A warm, fiery dark theme built on the midnight base with ember-orange accents
 * evoking volcanic lava and glowing coals. Deep blacks and browns create
 * atmosphere while the bright ember accent provides visual hierarchy.
 *
 * @package Phlix\VolcanicEmber
 * @since 1.0.0
 */
final class VolcanicEmberPlugin implements LifecycleInterface, ThemeSourceInterface
{
    /**
     * Canonical provenance key for this source.
     */
    public const SOURCE_NAME = 'volcanic-ember';

    /**
     * Nothing to do — the host registers the themes off the `instanceof`.
     *
     * @param ContainerInterface $container The host container (unused).
     */
    public function onEnable(ContainerInterface $container): void
    {
    }

    /**
     * Nothing to do — the host deregisters this source by name on disable.
     */
    public function onDisable(): void
    {
    }

    /**
     * A theme plugin subscribes to no events.
     *
     * @return array<class-string, string|callable> Always empty.
     */
    public function subscribedEvents(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function themeSourceName(): string
    {
        return self::SOURCE_NAME;
    }

    /**
     * @inheritDoc
     *
     * @return list<array<array-key, mixed>>
     */
    public function providedThemes(): array
    {
        return [
            [
                'id' => 'volcanic-ember',
                'name' => 'Volcanic Ember',
                'dark' => true,
                'extends' => 'midnight',
                'tokens' => [
                    // Accent ramp — ember-orange tones
                    '--accent' => '#ff6b4a',
                    '--accent-hover' => '#ff8a70',
                    // Pressed state; also foreground ink, so it holds AA on
                    // every ground (pinned in tests/TokenContrastTest.php).
                    // The prior #e54f2e measured 4.23:1 on --surface-3.
                    // Lifted on the same hue and saturation (HSL lightness
                    // 0.539 -> 0.567) to #e75a3b: 4.56:1 worst-ground
                    // (--surface-3) / 5.64:1 on --bg, still darker than
                    // --accent (5.74 worst) so the ramp order holds.
                    '--accent-active' => '#e75a3b',
                    '--accent-soft' => 'rgba(255, 107, 74, 0.14)',
                    // The ring is the sole desktop focus cue (box-shadow after
                    // outline: none) and must clear WCAG 1.4.11's 3:1 non-text
                    // floor across the full adjacency matrix of this theme's
                    // grounds (pinned in tests/TokenContrastTest.php). The
                    // review suggested >= 0.60, but ember red measures 2.54
                    // worst-adjacency at 0.60 — a dark red on dark volcanic
                    // browns never reaches 3:1 that low. 0.70 measures 3.16
                    // worst-adjacency / 3.54 same-ground.
                    '--accent-ring' => 'rgba(255, 107, 74, 0.70)',
                    // `--accent-text` is the accent color AS FOREGROUND text/
                    // icon (phlix-tokens contract; 40-plus ui sites paint it
                    // as `color: var(--accent-text)` on the dark elevation
                    // stack — 43 across 33 src/ files, measured 2026-11-06
                    // at phlix-ui `eb9e991c`).
                    // A near-black ink here — #0a0605 — measured 1.01:1 on
                    // --bg, invisible on every ground of this dark theme and
                    // far below the 4.5:1 AA floor. Ember orange as foreground
                    // measures 5.74:1 worst-ground; the law is pinned in
                    // tests/TokenContrastTest.php. The ink-on-fill role is
                    // `--text-on-accent` below, which stays near-black.
                    '--accent-text' => '#ff6b4a',

                    // Background + elevation stack — deep volcanic blacks and browns
                    '--bg' => '#0d0705',
                    '--surface' => '#1a0d0a',
                    '--surface-2' => '#261310',
                    '--surface-3' => '#331a14',
                    '--surface-glass' => 'rgba(30, 12, 10, 0.62)',
                    '--surface-glass-strong' => 'rgba(15, 5, 3, 0.82)',

                    // Text ramp — warm off-whites
                    '--text' => '#f0e6e4',
                    '--text-muted' => '#c4a8a4',
                    // Body-tier token (placeholders, hints, metadata on ui
                    // surfaces): AA 4.5:1 on every ground is the floor. The
                    // prior #8a7270 sat at 4.498 on --bg and degraded to 3.64
                    // on --surface-3. The review floated #96817f, but it still
                    // measures 4.42 on --surface-3 — one step short; #9d8987
                    // clears all four grounds (4.90 worst / 6.06 best) while
                    // keeping the warm hue and the ramp's hierarchy order —
                    // one series on a single ground, --bg, printed %.2f as
                    // the law source does: text 16.33 > muted 9.04 >
                    // subtle 6.06 > faint 5.15 (each term's ratio also
                    // holds its rank on every deeper ground the ui paints).
                    // Pinned in tests/TokenContrastTest.php.
                    '--text-subtle' => '#9d8987',
                    // Faint ink is AA-bound (>= 4.5:1) on the grounds the
                    // ui paints it onto today: ::placeholder ink on the
                    // --surface-2 command-palette panel (phlix-ui
                    // CommandPalette.vue .phlix-cmdk__input::placeholder)
                    // and empty-state ink on --bg (IndexRail.vue
                    // .index-rail__btn.is-empty). The --surface and
                    // modal-input grounds (--surface at 80 percent over
                    // --surface-2) are DEFENSIVE pins: the ui's hint
                    // rows there read --text-subtle today and ui
                    // tokens/contrast.test.ts still declares
                    // --text-faint WCAG-exempt, so these pins hold the
                    // floor for the moment that law-sync lands. The old
                    // #5a4a48 sat at 2.39 on --bg as a decorative tier;
                    // #917d78 clears every asserted ground (5.15 bg /
                    // 4.89 surface / 4.57 surface-2 / 4.84 modal
                    // composite) and stays strictly below
                    // --text-subtle. Pinned in
                    // tests/TokenContrastTest.php [S-themes-01 fix1].
                    '--text-faint' => '#917d78',
                    '--text-on-accent' => '#0a0605',

                    // Borders — warm-brown hairlines; boundary law carried by the
                    // contrast twin tests/TokenContrastTest.php [S-themes-22].
                    // Measured on the seven graded grounds, --border sits
                    // 1.05..1.19:1 and --border-strong 1.10..1.37:1 — below WCAG 1.4.11's
                    // 3:1 non-text floor on every ground. phlix-ui paints the
                    // tiers as elevation seams (var(--border) rules,
                    // var(--border-strong) card and menu outlines) while its
                    // src/tokens/contrast.test.ts designates --border* as
                    // decoration; this palette keeps the hairline posture, the
                    // ramp stays strict (subtle < border < strong), and every
                    // sub-floor pair is stated as BOUNDARY_DEBT in the twin —
                    // an owner-gated 3:1 lift of --border-strong reddens that
                    // debt law into positive law the moment it lands.
                    '--border' => '#2a1814',
                    '--border-subtle' => '#1a0e0c',
                    '--border-strong' => '#3a2220',

                    // Atmosphere
                    '--grain-opacity' => '0.035',
                    '--vignette' => 'rgba(0, 0, 0, 0.5)',
                    '--ambient' => 'rgba(255, 107, 74, 0.12)',

                    // Legacy aliases for SPA compatibility
                    '--color-bg' => '#0d0705',
                    '--color-surface' => '#1a0d0a',
                    '--color-text' => '#f0e6e4',
                    '--color-text-muted' => '#c4a8a4',
                    '--color-border' => '#2a1814',
                ],
            ],
        ];
    }
}
