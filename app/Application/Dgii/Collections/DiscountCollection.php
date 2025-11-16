<?php

namespace App\Application\Dgii\Collections;

use App\Application\Dgii\DTOs\DiscountDTO;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * @extends Collection<int, DiscountDTO>
 */
class DiscountCollection extends Collection
{
    /**
     * @param mixed $item
     * @return $this
     */
    public function add($item): static
    {
        if (! $item instanceof DiscountDTO) {
            throw new InvalidArgumentException('DiscountCollection only accepts DiscountDTO instances.');
        }

        return parent::add($item);
    }
}
