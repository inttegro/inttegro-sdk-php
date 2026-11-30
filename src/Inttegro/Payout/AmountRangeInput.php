<?php

namespace Inttegro\Payout;

/** Inclusive GHS payout range accepted by the API, expressed in pesewas. */
final class AmountRangeInput extends \Inttegro\DomainValue
{
    /** Inclusive lower bound. PHP type: `int`; wire field: `min`. */
    public readonly int $min;
    /** Inclusive upper bound. PHP type: `int`; wire field: `max`. */
    public readonly int $max;
    /** Create an inclusive minor-unit payout range. */
    public function __construct(int $min, int $max) { $this->min = $min; $this->max = $max; }
    /** Hydrate a payout range from its API representation. */
    public static function fromArray(array $data): static { return new static((int) $data['min'], (int) $data['max']); }
}
