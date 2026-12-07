<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassUpdater extends AbstractItemUpdater
{
    private const DOUBLE_RATE_THRESHOLD = 10;
    private const TRIPLE_RATE_THRESHOLD = 5;

    protected function updateQuality(Item $item): void
    {
        $this->increaseQuality($item, $this->dailyIncrease($item->sellIn));
    }

    /** La qualité tombe à 0 après le concert. */
    protected function updateExpiredQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }

    private function dailyIncrease(int $sellIn): int
    {
        if ($sellIn <= self::TRIPLE_RATE_THRESHOLD) {
            return 3;
        }

        if ($sellIn <= self::DOUBLE_RATE_THRESHOLD) {
            return 2;
        }

        return 1;
    }
}
