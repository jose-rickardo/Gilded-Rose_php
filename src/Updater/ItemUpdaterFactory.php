<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_PREFIX = 'Conjured';

    public function createFor(Item $item): ItemUpdater
    {
        return match (true) {
            $item->name === self::AGED_BRIE => new AgedBrieUpdater(),
            $item->name === self::BACKSTAGE_PASSES => new BackstagePassUpdater(),
            $item->name === self::SULFURAS => new SulfurasUpdater(),
            str_starts_with($item->name, self::CONJURED_PREFIX) => new ConjuredItemUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
