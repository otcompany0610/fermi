<?php

namespace App\Application\Dgii\Collections;

use App\Application\Dgii\DTOs\InvoiceLineDTO;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * @extends Collection<int, InvoiceLineDTO>
 */
class InvoiceLineCollection extends Collection
{
    /**
     * @param mixed $item
     * @return $this
     */
    public function add($item): static
    {
        if (! $item instanceof InvoiceLineDTO) {
            throw new InvalidArgumentException('InvoiceLineCollection only accepts InvoiceLineDTO instances.');
        }

        return parent::add($item);
    }
}
