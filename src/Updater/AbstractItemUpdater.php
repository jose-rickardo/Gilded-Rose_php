<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Squelette commun : une journée se déroule toujours dans le même ordre.
 *
 * 1. la qualité évolue selon le sellIn du jour,
 * 2. le sellIn diminue d'une unité,
 * 3. si la date de péremption est dépassée, la qualité évolue une seconde fois.
 */
abstract class AbstractItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;
    protected const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $this->updateQuality($item);

        $item->sellIn--;

        if ($item->sellIn < 0) {
            $this->updateExpiredQuality($item);
        }
    }

    abstract protected function updateQuality(Item $item): void;

    abstract protected function updateExpiredQuality(Item $item): void;

    protected function increaseQuality(Item $item, int $amount = 1): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = min(self::MAX_QUALITY, $item->quality + $amount);
        }
    }

    protected function decreaseQuality(Item $item, int $amount = 1): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
        }
    }
}
