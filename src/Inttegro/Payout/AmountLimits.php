<?php

namespace Inttegro\Payout;

/** Inclusive payout amount range. */
final class AmountLimits extends \Inttegro\DomainValue
{
    /**
     * Smallest payout amount accepted by the platform.
     *
     * Required response field. PHP type: `\Inttegro\Payout\LimitValue`; wire field: `min` (`object`).
     */
    public readonly \Inttegro\Payout\LimitValue $min;

    /**
     * Largest payout amount accepted by the platform.
     *
     * Required response field. PHP type: `\Inttegro\Payout\LimitValue`; wire field: `max` (`object`).
     */
    public readonly \Inttegro\Payout\LimitValue $max;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->min = \Inttegro\ValueHydrator::object($data['min'] ?? null, [\Inttegro\Payout\LimitValue::class], false);
        $this->max = \Inttegro\ValueHydrator::object($data['max'] ?? null, [\Inttegro\Payout\LimitValue::class], false);
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): static
    {
        return new static($data);
    }
}
