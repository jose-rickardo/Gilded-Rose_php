<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Objet légendaire : il ne doit jamais être vendu et ne perd jamais de qualité.
 */
final class SulfurasUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
    }
}
