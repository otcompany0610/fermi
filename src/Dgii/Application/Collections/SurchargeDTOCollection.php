<?php

namespace Dgii\Application\Collections;

use Dgii\Application\DTOs\SurchargeDTO;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * @extends Collection<int, SurchargeDTO>
 */
class SurchargeDTOCollection extends Collection
{
    /**
     * @param  mixed  $item
     * @return $this
     */
    public function add($item): static
    {
        if (! $item instanceof SurchargeDTO) {
            throw new InvalidArgumentException('SurchargeCollection only accepts SurchargeDTO instances.');
        }

        return parent::add($item);
    }
}
