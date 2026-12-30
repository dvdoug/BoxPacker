<?php

/**
 * Box packing (3D bin packing, knapsack problem).
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace DVDoug\BoxPacker;

use function strcmp;

class DefaultItemSorter implements ItemSorter
{
    public function compare(Item $itemA, Item $itemB): int
    {
        $groupA = $itemA instanceof LinkedItem ? $itemA->getLinkedItemGroup() : null;
        $groupB = $itemB instanceof LinkedItem ? $itemB->getLinkedItemGroup() : null;
        if ($groupA !== $groupB) {
            // Numeric strings such as '1' and '01' can compare equal but identify different groups.
            return ($groupA <=> $groupB) ?: strcmp((string) $groupA, (string) $groupB);
        }

        $volumeDecider = $itemB->getWidth() * $itemB->getLength() * $itemB->getDepth() <=> $itemA->getWidth() * $itemA->getLength() * $itemA->getDepth();
        if ($volumeDecider !== 0) {
            return $volumeDecider;
        }
        $weightDecider = $itemB->getWeight() <=> $itemA->getWeight();
        if ($weightDecider !== 0) {
            return $weightDecider;
        }

        return $itemA->getDescription() <=> $itemB->getDescription();
    }
}
