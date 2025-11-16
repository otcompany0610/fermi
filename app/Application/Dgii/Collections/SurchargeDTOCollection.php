<?php

namespace App\Application\Dgii\Collections;

use App\Application\Dgii\DTOs\SurchargeDTO;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * @extends Collection<int, SurchargeDTO>
 */
class SurchargeDTOCollection extends Collection
{
    /**
     * @param mixed $item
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
