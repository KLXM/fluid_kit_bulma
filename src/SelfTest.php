<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\Extension\AsFluidSelfTest;
use Throwable;

use function is_a;
use function str_contains;

/**
 * Renders every element of the kit with the content of the demo website.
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
        $check(str_contains($kit->design()->css(), '--bulma-primary-h:'), 'Bulma: design values are variables of Bulma');

        $samples = [];
        foreach ((static fn (string $file): array => (array) require $file)($kit->path('demo/pages.php')) as $page) {
            foreach ($page['blocks'] as $block) {
                $samples['bulma.' . $block['type']][] = $block['data'] ?? [];
            }
        }
        foreach (BlockModule::all() as $key => $class) {
            if (!is_a($class, Element::class, true)) {
                continue;
            }
            $check(isset($samples[$key]), 'Bulma: sample in the demo for "' . $key . '"');
            foreach ($samples[$key] ?? [] as $data) {
                // YForm needs a request: on the console the form is rendered without its fields
                $data = 'cli' === PHP_SAPI && 'bulma.form' === $key ? ['fields' => []] + $data : $data;
                try {
                    $html = $class::renderData($class::blockFromData('selftest', $data));
                    $check(str_contains($html, '<div') && !str_contains($html, ' style="'), 'Bulma: output of "' . $key . '"');
                } catch (Throwable $e) {
                    $check(false, 'Bulma: "' . $key . '": ' . $e->getMessage());
                }
            }
        }

        return ['ok' => $ok, 'fails' => $fails];
    }
}
