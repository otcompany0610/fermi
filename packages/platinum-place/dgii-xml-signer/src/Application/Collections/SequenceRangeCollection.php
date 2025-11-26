<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Collections;

use Application\DTOs\DiscountDTO;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CancellationDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SequenceRangeDTO;

/**
 * @extends Collection<int, DiscountDTO>
 */
class SequenceRangeCollection extends Collection
{
    /**
     * @param  mixed  $item
     * @return $this
     */
    public function add($item): static
    {
        if (! $item instanceof SequenceRangeDTO) {
            throw new InvalidArgumentException('An unexpected error occurred.');
        }

        return parent::add($item);
    }
}
