<?php

declare(strict_types=1);

namespace Phlix\VolcanicEmber\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\CoversClass;
use Phlix\VolcanicEmber\VolcanicEmberPlugin;

#[CoversClass(VolcanicEmberPlugin::class)]
final class VolcanicEmberPluginTest extends TestCase
{
    private VolcanicEmberPlugin $plugin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->plugin = new VolcanicEmberPlugin();
    }

    #[Test]
    public function testImplementsLifecycleInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Shared\Plugin\LifecycleInterface::class, $this->plugin);
    }

    #[Test]
    public function testImplementsThemeSourceInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Theming\ThemeSourceInterface::class, $this->plugin);
    }

    #[Test]
    public function testThemeSourceNameReturnsCorrectValue(): void
    {
        $this->assertSame('volcanic-ember', $this->plugin->themeSourceName());
    }

    #[Test]
    public function testProvidedThemesReturnsExpectedStructure(): void
    {
        $themes = $this->plugin->providedThemes();

        // No assertIsArray here: providedThemes() is declared `: array`, so the
        // language itself enforces arrayness and PHPStan level 9 flags the
        // assertion as one that can never fail. Count + shape are the checks.
        $this->assertCount(1, $themes);
        $this->assertNotEmpty($themes, 'Plugin must provide at least one theme');

        $theme = $themes[0];
        $this->assertSame('volcanic-ember', $theme['id']);
        $this->assertSame('Volcanic Ember', $theme['name']);
        $this->assertTrue($theme['dark']);
        $this->assertSame('midnight', $theme['extends']);
        $this->assertArrayHasKey('tokens', $theme);
    }

    #[Test]
    public function testAllTokensAreValidCssValues(): void
    {
        $themes = $this->plugin->providedThemes();
        $theme = $themes[0];
        $tokens = $theme['tokens'];

        // assertIsArray introduces the iterable type for level 9: $theme is
        // `array<mixed>`, so $tokens arrives here as `mixed` and a bare foreach
        // would be an unchecked operation on a possibly non-iterable value.
        $this->assertIsArray($tokens);

        $forbidden = ['var(', 'url(', '/*', ';', '}', '{', '\\', "\n", "\t"];

        foreach ($tokens as $token => $value) {
            // Narrow key and value before use: both are `mixed` out of
            // `array<mixed>`, and the failure messages interpolate the name.
            $this->assertIsString($token, 'Token name must be a string');
            $this->assertIsString($value, "Token {$token} must have a string value");
            $this->assertNotEmpty($value, "Token {$token} must not be empty");

            foreach ($forbidden as $f) {
                $this->assertStringNotContainsString(
                    $f,
                    $value,
                    "Token {$token} contains forbidden CSS construct \"{$f}\""
                );
            }
        }
    }

    #[Test]
    public function testLegacyColorAliasesMirrorTheirCanonicalPrimaries(): void
    {
        // Review theme-volcanic-ember__webux m3: the five --color-* SPA
        // aliases ship as literals, not var() references — the payload's
        // no-var() law (testAllTokensAreValidCssValues above) fixes that
        // choice. The remaining risk is drift: a future token edit that
        // updates `--bg` but forgets `--color-bg`, leaving the SPA reading
        // a stale literal. This pin makes that red in the same commit.
        $themes = $this->plugin->providedThemes();
        $tokens = $themes[0]['tokens'];
        // assertIsArray introduces the iterable type for level 9 (same
        // rationale as in testAllTokensAreValidCssValues).
        $this->assertIsArray($tokens);

        $aliases = [
            '--color-bg' => '--bg',
            '--color-surface' => '--surface',
            '--color-text' => '--text',
            '--color-text-muted' => '--text-muted',
            '--color-border' => '--border',
        ];

        foreach ($aliases as $alias => $canonical) {
            $this->assertArrayHasKey($alias, $tokens, "Legacy alias {$alias} must ship");
            $this->assertArrayHasKey($canonical, $tokens, "Canonical token {$canonical} must ship");

            // Narrow both values before comparing: they arrive as `mixed`
            // out of array<mixed> and the message interpolates them.
            $aliasValue = $tokens[$alias];
            $canonicalValue = $tokens[$canonical];
            $this->assertIsString($aliasValue);
            $this->assertIsString($canonicalValue);
            $this->assertSame(
                $canonicalValue,
                $aliasValue,
                "Legacy alias {$alias} drifted from {$canonical} — the SPA reads "
                . "the alias name, so update both literals together"
            );
        }
    }

    #[Test]
    public function testOnEnableDoesNotThrow(): void
    {
        // Official PHPUnit contract for "running this must not throw": the
        // prior body ended in an always-true assertion, one that can
        // never fail (flagged by PHPStan level 9 on the tests corpus).
        $this->expectNotToPerformAssertions();
        $container = $this->createStub(\Psr\Container\ContainerInterface::class);

        $this->plugin->onEnable($container);
    }

    #[Test]
    public function testOnDisableDoesNotThrow(): void
    {
        // See testOnEnableDoesNotThrow for why that tautology was replaced.
        $this->expectNotToPerformAssertions();

        $this->plugin->onDisable();
    }

    #[Test]
    public function testSubscribedEventsReturnsEmptyArray(): void
    {
        $events = $this->plugin->subscribedEvents();
        // No assertIsArray here: subscribedEvents() is declared `: array`.
        // The family standard [S-themes-19] pins the empty map EXACTLY.
        $this->assertSame([], $events);
    }

    /**
     * [S-themes-19, finding phlix-themes-024] The ten `--color-*` aliases with
     * zero `var()` consumers in the shipped SPA, per the 2026-12-02 re-census
     * at phlix-ui `14eb7ca8` that split the S228 thirteen into ten dead and
     * three re-livened names. The live trio — `--color-primary`,
     * `--color-text-secondary` and `--color-error-bg` — gained consumers and is
     * deliberately NOT listed; ported from the sample reference law
     * (SampleThemePluginTest::DEAD_ALIASES). Setting a dead alias is a no-op
     * that only inflates the payload, so it stays forbidden here.
     *
     * @var list<string>
     */
    private const DEAD_ALIASES = [
        '--color-primary-hover',
        '--color-primary-active',
        '--color-text-subtle',
        '--color-surface-hover',
        '--color-surface-elevated',
        '--color-surface-active',
        '--color-border-subtle',
        '--color-success-bg',
        '--color-warning-bg',
        '--color-info-bg',
    ];

    /**
     * Ported family law [S-themes-19, finding phlix-themes-024]: no theme in
     * this payload may set a dead alias token.
     */
    #[Test]
    public function testNoThemeSetsADeadColorAliasToken(): void
    {
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = $payload['id'] ?? null;
            $this->assertIsString($id);
            $tokens = (array) ($payload['tokens'] ?? []);

            foreach (self::DEAD_ALIASES as $dead) {
                $this->assertArrayNotHasKey(
                    $dead,
                    $tokens,
                    "Theme {$id} sets {$dead}, which no shipped SPA rule reads."
                );
            }
        }
    }


    /**
     * [S-themes-19, finding phlix-themes-025] README <-> providedThemes()
     * drift guard: the README palette is the user-facing colour contract, so
     * every colour it documents must exist in a shipped payload. Table rows
     * pairing a backticked `--token` cell with a backticked colour are bound
     * to that token (PAIR law); label-form rows bind their first lone-colour
     * cell to ANY payload value (MEMBERSHIP law); token-led bullets and
     * `--...` prose lines pair each token with its first following colour,
     * and a colour leading a token-free line is membership-checked (the rest
     * of such a line is scoping prose and never parsed). Every other column
     * is documentation prose and deliberately untouched. Each shipped theme
     * id and every `--color-*` token name must appear in the README text.
     * The count floors are the coverage measured 2026-12-10: additions to
     * the palette tables stay free, deletions go loud.
     */
    #[Test]
    public function testTheReadmePaletteMatchesTheShippedPayload(): void
    {
        $path = __DIR__ . '/../README.md';
        $this->assertFileExists($path);
        $readme = (string) file_get_contents($path);

        $tokenValues = [];
        $allValues = [];
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = $payload['id'] ?? null;
            $this->assertIsString($id);
            $this->assertStringContainsString(
                $id,
                $readme,
                "Theme id {$id} is not named in the README."
            );
            foreach ((array) ($payload['tokens'] ?? []) as $key => $value) {
                $this->assertIsString($value);
                $token = strtolower((string) $key);
                $colour = strtolower($value);
                $tokenValues[$token][$colour] = true;
                $allValues[$colour] = true;
            }
        }

        $colourPattern = '(?:#[0-9a-fA-F]{3,8}|rgba\([0-9.,\s]*\)'
            . '|hsla\([0-9.,%\s]*\)|[01]\.\d+)';
        $failures = [];
        $pairs = 0;
        $memberships = 0;

        $scanInline = static function (string $line) use (
            &$pairs,
            &$memberships,
            &$failures,
            $colourPattern,
            $tokenValues,
            $allValues
        ): void {
            $cellPattern = '/`(--[a-z0-9-]+)`|`(' . $colourPattern . ')`/';
            if (preg_match_all($cellPattern, $line, $cells, PREG_SET_ORDER) < 1) {
                return;
            }

            $pending = null;
            $sawToken = false;
            foreach ($cells as $cell) {
                if (($cell[1] ?? '') !== '') {
                    $pending = strtolower($cell[1]);
                    $sawToken = true;
                } elseif (($cell[2] ?? '') !== '') {
                    $value = strtolower($cell[2]);
                    if ($pending !== null) {
                        if (!isset($tokenValues[$pending][$value])) {
                            $failures[] = "line pairs {$pending} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $pending = null;
                    } elseif (!$sawToken) {
                        if (!isset($allValues[$value])) {
                            $failures[] = "line documents {$value},"
                                . ' which no shipped payload sets';
                        }
                        ++$memberships;
                        return;
                    }
                }
            }
        };

        foreach (explode("\n", $readme) as $line) {
            $trimmed = trim($line);
            if (str_starts_with($trimmed, '|')) {
                $cells = array_map('trim', explode('|', $trimmed));
                $cellCount = count($cells);
                $paired = false;
                for ($i = 0; $i + 1 < $cellCount; ++$i) {
                    $tokenPattern = '/^`--[a-z0-9-]+`$/';
                    $valuePattern = '/`(' . $colourPattern . ')`/';
                    if (
                        preg_match($tokenPattern, $cells[$i]) === 1
                        && preg_match($valuePattern, $cells[$i + 1], $hit) === 1
                    ) {
                        $token = strtolower(trim($cells[$i], '`'));
                        $value = strtolower($hit[1]);
                        if (!isset($tokenValues[$token][$value])) {
                            $failures[] = "table row pairs {$token} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $paired = true;
                        break;
                    }
                }
                if (!$paired) {
                    for ($i = 1; $i < $cellCount; ++$i) {
                        $lonePattern = '/^`(' . $colourPattern . ')`$/';
                        if (preg_match($lonePattern, $cells[$i], $hit) === 1) {
                            $value = strtolower($hit[1]);
                            if (!isset($allValues[$value])) {
                                $failures[] = "table row documents {$value},"
                                    . ' which no shipped payload sets';
                            }
                            ++$memberships;
                            break;
                        }
                    }
                }
            } elseif (
                str_starts_with($trimmed, '- ')
                || str_starts_with($trimmed, '* ')
                || str_starts_with($trimmed, '`--')
            ) {
                $scanInline($trimmed);
            }
        }

        foreach (array_keys($tokenValues) as $token) {
            if (str_starts_with($token, '--color-')) {
                $this->assertStringContainsString(
                    $token,
                    $readme,
                    "Shipped alias token {$token} is not named in the README."
                );
            }
        }

        $this->assertSame(
            [],
            $failures,
            "README palette drifted from providedThemes():\n  - "
                . implode("\n  - ", $failures)
        );

        $this->assertGreaterThanOrEqual(
            31,
            $pairs,
            'README paired-value coverage fell below the measured floor'
                . ' (31): silently dropping palette rows is what this'
                . ' guard exists to catch.'
        );
    }
}
