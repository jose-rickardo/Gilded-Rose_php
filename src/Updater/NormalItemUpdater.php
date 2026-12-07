<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

class NormalItemUpdater extends AbstractItemUpdater
{
    protected const DEGRADATION = 1;

    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item, static::DEGRADATION);
    }

    /** Une fois la date dépassée, la qualité se dégrade deux fois plus vite. */
    protected function updateExpiredQuality(Item $item): void
    {
        $this->decreaseQuality($item, static::DEGRADATION);
    }
}
