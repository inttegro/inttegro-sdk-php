<?php

namespace Inttegro\Payout;

/** Typed payout limits accepted by the payout settings operation. */
final class LimitsInput extends \Inttegro\DomainValue
{
    /** Currency-specific amount limits. PHP type: `AmountLimitsInput`; wire field: `amount`. */
    public readonly AmountLimitsInput $amount;
    /** Create typed payout limit settings. */
    public function __construct(AmountLimitsInput $amount) { $this->amount = $amount; }
    /** Hydrate payout limit settings from their API representation. */
    public static function fromArray(array $data): static { return new static(AmountLimitsInput::fromArray($data['amount'])); }
}
