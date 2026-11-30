<?php

namespace Klxm\FluidKitBulma;

use Override;
use Redaxo\Core\Addon\Addon;
use Redaxo\Core\ExtensionPoint\Extension;

/** Example kit „Bulma“ for fluid plus ({@see BulmaKit}) and the choice of the kit per domain ({@see KitPerDomain}). */
final class FluidKitBulmaAddon extends Addon
{
    #[Override]
    public function boot(): void
    {
        Extension::register('FLUID_KIT', KitPerDomain::choose(...));
    }
}
