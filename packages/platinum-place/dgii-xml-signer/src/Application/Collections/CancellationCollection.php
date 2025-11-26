<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Collections;

use Application\DTOs\DiscountDTO;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CancellationDTO;

/**
 * @extends Collection<int, DiscountDTO>
 */
class CancellationCollection extends Collection
{
    /**
     * @param  mixed  $item
     * @return $this
     */
    public function add($item): static
    {
        if (! $item instanceof CancellationDTO) {
            throw new InvalidArgumentException('An unexpected error occurred.');
        }

        return parent::add($item);
    }
}
