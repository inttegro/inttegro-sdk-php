<?php

namespace Inttegro\Payout;

/** Closed set of currency-specific payout ranges accepted by the API. */
final class AmountLimitsInput extends \Inttegro\DomainValue
{
    /** Ghana cedi payout range. PHP type: `AmountRangeInput`; wire field: `ghs`. */
    public readonly AmountRangeInput $ghs;
    /** Create the closed currency-specific payout input. */
    public function __construct(AmountRangeInput $ghs) { $this->ghs = $ghs; }
    /** Hydrate the input from its API representation. */
    public static function fromArray(array $data): static { return new static(AmountRangeInput::fromArray($data['ghs'])); }
}
