<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const BRIE = 'Aged Brie';
    private const PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    /**
     * @return iterable<string, array{string, int, int, int, int}>
     */
    public function rulesProvider(): iterable
    {
        // [nom, sellIn initial, quality initiale, sellIn attendu, quality attendue]

        // Article normal
        yield 'normal : -1 qualité par jour' => ['+5 Dexterity Vest', 10, 20, 9, 19];
        yield 'normal : date dépassée, dégradation x2' => ['+5 Dexterity Vest', 0, 20, -1, 18];
        yield 'normal : jamais négatif' => ['+5 Dexterity Vest', 5, 0, 4, 0];
        yield 'normal : jamais négatif (date dépassée, qualité 1)' => ['+5 Dexterity Vest', 0, 1, -1, 0];

        // Aged Brie
        yield 'brie : gagne en qualité' => [self::BRIE, 5, 10, 4, 11];
        yield 'brie : date dépassée, +2' => [self::BRIE, 0, 10, -1, 12];
        yield 'brie : plafonné à 50' => [self::BRIE, 5, 50, 4, 50];
        yield 'brie : plafonné à 50 (date dépassée)' => [self::BRIE, 0, 49, -1, 50];

        // Sulfuras
        yield 'sulfuras : ne change jamais' => [self::SULFURAS, 0, 80, 0, 80];
        yield 'sulfuras : sellIn négatif inchangé' => [self::SULFURAS, -1, 80, -1, 80];

        // Backstage passes
        yield 'pass : +1 à plus de 10 jours' => [self::PASS, 11, 20, 10, 21];
        yield 'pass : +2 à 10 jours' => [self::PASS, 10, 20, 9, 22];
        yield 'pass : +2 à 6 jours' => [self::PASS, 6, 20, 5, 22];
        yield 'pass : +3 à 5 jours' => [self::PASS, 5, 20, 4, 23];
        yield 'pass : +3 à 1 jour' => [self::PASS, 1, 20, 0, 23];
        yield 'pass : 0 après le concert' => [self::PASS, 0, 20, -1, 0];
        yield 'pass : plafonné à 50' => [self::PASS, 5, 49, 4, 50];

        // Conjured
        yield 'conjured : -2 qualité par jour' => ['Conjured Mana Cake', 3, 6, 2, 4];
        yield 'conjured : date dépassée, -4' => ['Conjured Mana Cake', 0, 6, -1, 2];
        yield 'conjured : jamais négatif' => ['Conjured Mana Cake', 3, 1, 2, 0];
        yield 'conjured : jamais négatif (date dépassée)' => ['Conjured Mana Cake', 0, 3, -1, 0];
    }

    /**
     * @dataProvider rulesProvider
     */
    public function testUpdateQualityAppliesBusinessRules(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $items = [new Item($name, $sellIn, $quality)];

        (new GildedRose($items))->updateQuality();

        self::assertSame($name, $items[0]->name);
        self::assertSame($expectedSellIn, $items[0]->sellIn, 'sellIn');
        self::assertSame($expectedQuality, $items[0]->quality, 'quality');
    }

    public function testEveryItemOfTheInventoryIsUpdated(): void
    {
        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item(self::BRIE, 2, 0),
            new Item(self::SULFURAS, 0, 80),
            new Item('Conjured Mana Cake', 3, 6),
        ];

        (new GildedRose($items))->updateQuality();

        self::assertSame(
            ['9, 19', '1, 1', '0, 80', '2, 4'],
            array_map(static fn (Item $i): string => "{$i->sellIn}, {$i->quality}", $items)
        );
    }
}
