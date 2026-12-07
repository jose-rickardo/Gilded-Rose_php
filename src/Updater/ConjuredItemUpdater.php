<?php

declare(strict_types=1);

namespace GildedRose\Updater;

/**
 * Les articles « Conjured » se dégradent deux fois plus vite qu'un article normal.
 */
final class ConjuredItemUpdater extends NormalItemUpdater
{
    protected const DEGRADATION = 2;
}
