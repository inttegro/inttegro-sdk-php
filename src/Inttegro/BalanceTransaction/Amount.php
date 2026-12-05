<?php

namespace Inttegro\BalanceTransaction;


/**
 * Amount details associated with balance transaction.
 *
 * This immutable value hydrates decoded API `snake_case` data into typed `camelCase` properties.
 * Use `fromArray()` for wire data; `toArray()`, array access, and JSON serialization expose the API
 * wire representation. Nullable properties correspond to optional API fields.
 *
 * @see \Inttegro\DomainValue
 */
final class Amount extends \Inttegro\DomainValue
{
    /** Payment-only available partition in minor units. Optional response field; wire field: `available`. */
    public readonly ?int $available;

    /**
     * Currency code as stored on the transaction.
     *
     * Required response field. PHP type: `string`; wire field: `currency` (`string`).
     *
     * @var string
     */
    public readonly string $currency;

    /** Payment-only pending partition in minor units. Optional response field; wire field: `pending`. */
    public readonly ?int $pending;

    /** Payment-only spent partition in minor units. Zero remains present. Optional response field; wire field: `spent`. */
    public readonly ?int $spent;

    /**
     * Unsigned amount in the currency's smallest unit.
     *
     * Required response field. PHP type: `int`; wire field: `value` (`integer`).
     * Interpret the integer in the smallest unit of `currency`; do not treat it as a floating-point
     * major-unit amount.
     *
     * @var int
     */
    public readonly int $value;

    /**
     * Hydrates an Amount from decoded Inttegro API data.
     *
     * @param array<string, mixed> $data Wire object keyed by `snake_case` API field names.
     */
    public function __construct(array $data)
    {
        $this->available = \Inttegro\ValueHydrator::int($data['available'] ?? null, true);
        $this->currency = \Inttegro\ValueHydrator::string($data['currency'] ?? null, false);
        $this->pending = \Inttegro\ValueHydrator::int($data['pending'] ?? null, true);
        $this->spent = \Inttegro\ValueHydrator::int($data['spent'] ?? null, true);
        $this->value = \Inttegro\ValueHydrator::int($data['value'] ?? null, false);
    }

    /**
     * Creates an Amount from its decoded API wire representation.
     *
     * @param array<string, mixed> $data Wire object keyed by `snake_case` API field names.
     * @return static A typed, immutable Amount value.
     */
    public static function fromArray(array $data): static
    {
        return new static($data);
    }
}
