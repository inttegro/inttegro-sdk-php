<?php

namespace Inttegro\Payout;

/** Typed selection of one supported payout aging rule. */
final class BTAgingSpecSelection extends \Inttegro\DomainValue
{
    /** Selected stable identifier. PHP type: `BTAgingSpecId`; wire field: `id`. */
    public readonly BTAgingSpecId $id;
    /** Create a typed payout aging-rule selection. */
    public function __construct(BTAgingSpecId $id) { $this->id = $id; }
    /** Hydrate an aging-rule selection from its API representation. */
    public static function fromArray(array $data): static { return new static(BTAgingSpecId::from($data['id'])); }
}
