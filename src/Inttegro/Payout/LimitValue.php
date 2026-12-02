<?php

namespace Inttegro\Payout;

/** A payout limit expressed in the currency's smallest unit. */
final class LimitValue extends \Inttegro\DomainValue
{
    /** Required integer amount. PHP type: `int`; wire field: `value`. */
    public readonly int $value;
    /** Create a typed payout limit value. */
    public function __construct(int $value) { $this->value = $value; }
    /** Hydrate a payout limit value from its API representation. */
    public static function fromArray(array $data): static { return new static((int) $data['value']); }
}
