<?php

namespace Inttegro\Offer;

final class PromotionPage extends \Inttegro\DomainValue
{
    public readonly ?int $number;
    public readonly ?int $size;
    /** @var list<Promotion> */ public readonly array $promos;
    /** @var list<Coupon> */ public readonly array $coupons;
    /** @var list<Discount> */ public readonly array $discounts;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->number = \Inttegro\ValueHydrator::int($data['number'] ?? null, true);
        $this->size = \Inttegro\ValueHydrator::int($data['size'] ?? null, true);
        $this->promos = \Inttegro\ValueHydrator::objects($data['promos'] ?? null, [Promotion::class]);
        $this->coupons = \Inttegro\ValueHydrator::objects($data['coupons'] ?? null, [Coupon::class]);
        $this->discounts = \Inttegro\ValueHydrator::objects($data['discounts'] ?? null, [Discount::class]);
    }

    public static function fromArray(array $data): static { return new static($data); }
}
