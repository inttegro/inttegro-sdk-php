<?php

namespace Inttegro\Payout;

/** Closed set of currency-specific payout amount limits returned by the API. */
final class AmountLimitsByCurrency extends \Inttegro\DomainValue
{
    /** Ghana cedi payout range. PHP type: `AmountLimits`; wire field: `ghs`. */
    public readonly AmountLimits $ghs;
    /** Create the closed currency-specific payout limit set. */
    public function __construct(AmountLimits $ghs) { $this->ghs = $ghs; }
    /** Hydrate currency-specific payout limits from the API representation. */
    public static function fromArray(array $data): static
    {
        return new static(AmountLimits::fromArray($data['ghs']));
    }
}
