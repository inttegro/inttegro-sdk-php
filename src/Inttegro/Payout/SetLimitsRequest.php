<?php

namespace Inttegro\Payout;

/** Complete closed-schema request for setting payout limits. */
final class SetLimitsRequest extends \Inttegro\DomainValue
{
    /** Payout limit settings. PHP type: `LimitsInput`; wire field: `limits`. */
    public readonly LimitsInput $limits;
    /** Create a request for setting payout limits. */
    public function __construct(LimitsInput $limits) { $this->limits = $limits; }
    /** Hydrate the request from its API representation. */
    public static function fromArray(array $data): static { return new static(LimitsInput::fromArray($data['limits'])); }
}
