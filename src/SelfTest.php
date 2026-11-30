<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\Extension\AsFluidSelfTest;
use Klxm\Fluid\Kit;
use Throwable;

use function basename;
use function glob;
use function str_contains;

use const PHP_SAPI;

/**
 * Renders every element of the kit in every variant it offers, with the content of the demo.
 *
 * @internal
 */
final class SelfTest
{
    /** @return array{ok: int, fails: list<string>} */
    #[AsFluidSelfTest('Kit Bulma')]
    public static function selftest(): array
    {
        $ok = 0;
        $fails = [];
        $check = static function (bool $cond, string $label) use (&$ok, &$fails): void {
            $cond ? ++$ok : $fails[] = $label;
        };
        $kit = BulmaKit::instance();
        $check(null === $kit->parent(), 'Bulma: no parent kit');
        $check([] !== $kit->design()->tokens() && str_contains($kit->design()->css(), '--bulma-primary-h:'), 'Bulma: design values are variables of Bulma');

        $samples = [];
        foreach ((static fn (string $file): array => (array) require $file)($kit->path('demo/pages.php')) as $page) {
            foreach ($page['blocks'] as $block) {
                $samples[$block['type'] ?? $block['module']] ??= $block['data'] ?? [];
            }
        }
        // YForm needs a request: on the console the form element is rendered without its form
        if ('cli' === PHP_SAPI && isset($samples['form'])) {
            $samples['form']['fields'] = [];
        }
        // definitions are kept per class: determine them with the website's kit before switching
        foreach (BlockModule::all() as $class) {
            $class::definition();
        }
        KitPerDomain::$force = true;
        Kit::reset();
        try {
            foreach (glob($kit->path('views/*.php')) ?: [] as $file) {
                $type = basename($file, '.php');
                $class = BlockModule::classFor('fluid.' . $type);
                $check(null !== $class && isset($samples[$type]), 'Bulma: element and sample for view "' . $type . '"');
                if (null === $class) {
                    continue;
                }
                $drop = $kit->block($type)['variants'] ?? [];
                foreach (['' => '', ...$class::variants()] as $variant => $label) {
                    if (false === ($drop[$variant] ?? null) || ('' === $variant && [] !== $class::variants())) {
                        continue;
                    }
                    $name = $type . ('' !== $variant ? ':' . $variant : '');
                    try {
                        $html = $class::renderData($class::blockFromData('selftest', ('' !== $variant ? ['variant' => $variant] : []) + ($samples[$type] ?? [])));
                        $check(str_contains($html, '<div') && !str_contains($html, ' style="'), 'Bulma: output of "' . $name . '"');
                    } catch (Throwable $e) {
                        $check(false, 'Bulma: "' . $name . '": ' . $e->getMessage());
                    }
                }
            }
        } finally {
            KitPerDomain::$force = false;
            Kit::reset();
        }

        return ['ok' => $ok, 'fails' => $fails];
    }
}
