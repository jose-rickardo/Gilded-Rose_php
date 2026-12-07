<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterFactory;

final class GildedRose
{
    private ItemUpdaterFactory $updaterFactory;

    public function __construct(
        private array $items,
        ?ItemUpdaterFactory $updaterFactory = null
    ) {
        $this->updaterFactory = $updaterFactory ?? new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterFactory->createFor($item)->update($item);
        }
    }
}
