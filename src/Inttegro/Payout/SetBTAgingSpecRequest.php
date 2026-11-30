<?php

namespace Inttegro\Payout;

/** Complete closed-schema request for selecting payout balance-transaction aging. */
final class SetBTAgingSpecRequest extends \Inttegro\DomainValue
{
    /** Selected aging rule. PHP type: `BTAgingSpecSelection`; wire field: `bt_aging_spec`. */
    public readonly BTAgingSpecSelection $btAgingSpec;
    /** Create a request for selecting payout balance-transaction aging. */
    public function __construct(BTAgingSpecSelection $btAgingSpec) { $this->btAgingSpec = $btAgingSpec; }
    /** Hydrate the request from its API representation. */
    public static function fromArray(array $data): static { return new static(BTAgingSpecSelection::fromArray($data['bt_aging_spec'])); }
}
