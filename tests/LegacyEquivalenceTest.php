<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;
use Tests\Legacy\LegacyGildedRose;

/**
 * Golden master : pour tous les articles qui existaient avant l'ajout de
 * « Conjured », le code refactoré doit se comporter exactement comme l'ancien.
 */
class LegacyEquivalenceTest extends TestCase
{
    private const DAYS = 40;

    public function testRefactoredCodeMatchesLegacyBehaviour(): void
    {
        $names = [
            'Elixir of the Mongoose',
            'Aged Brie',
            'Backstage passes to a TAFKAL80ETC concert',
            'Sulfuras, Hand of Ragnaros',
        ];

        $legacyItems = [];
        $newItems = [];
        foreach ($names as $name) {
            for ($sellIn = -12; $sellIn <= 20; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $legacyItems[] = new Item($name, $sellIn, $quality);
                    $newItems[] = new Item($name, $sellIn, $quality);
                }
            }
        }
        // Sulfuras est légendaire : qualité 80
        $legacyItems[] = new Item($names[3], 0, 80);
        $newItems[] = new Item($names[3], 0, 80);

        $legacy = new LegacyGildedRose($legacyItems);
        $refactored = new GildedRose($newItems);

        for ($day = 1; $day <= self::DAYS; $day++) {
            $legacy->updateQuality();
            $refactored->updateQuality();

            foreach ($legacyItems as $index => $expected) {
                self::assertSame(
                    (string) $expected,
                    (string) $newItems[$index],
                    "Écart au jour {$day} (article n°{$index})"
                );
            }
        }
    }
}
