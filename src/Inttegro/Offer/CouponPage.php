<?php

namespace Inttegro\Offer;

final class CouponPage extends \Inttegro\DomainValue
{
    public readonly ?int $number;
    public readonly ?int $size;
    /** @var list<Coupon> */ public readonly array $coupons;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->number = \Inttegro\ValueHydrator::int($data['number'] ?? null, true);
        $this->size = \Inttegro\ValueHydrator::int($data['size'] ?? null, true);
        $this->coupons = \Inttegro\ValueHydrator::objects($data['coupons'] ?? null, [Coupon::class]);
    }

    public static function fromArray(array $data): static { return new static($data); }
}
