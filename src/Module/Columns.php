<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Kit;
use Klxm\Fluid\LayoutBlock;
use Klxm\FluidKitBulma\BulmaKit;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

/**
 * 11. Elements side by side: fluid brings everything (LayoutBlock), the kit only registers it and has the CSS (.lay-…).
 */
#[AsModule('bulma.layout', new Translatable('fluid_kit_bulma_layout'))]
final class Columns extends LayoutBlock
{
    #[Override]
    public static function kit(): Kit
    {
        return BulmaKit::instance();
    }
}
