<?php

namespace Inttegro\Offer;

use DateTimeImmutable;

final class Coupon extends \Inttegro\DomainValue
{
    public readonly string $id;
    public readonly string $code;
    /** @var array<string, mixed> */ public readonly array $profile;
    public readonly ?string $reference;
    public readonly bool $active;
    /** @var list<array<string, mixed>> */ public readonly array $benefits;
    /** @var array<string, mixed> */ public readonly array $promoDefaults;
    /** @var array<string, string> */ public readonly array $customData;
    public readonly DateTimeImmutable $createdAt;
    public readonly ?DateTimeImmutable $updatedAt;
    public readonly ?DateTimeImmutable $archivedAt;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->id = \Inttegro\ValueHydrator::string($data['id'] ?? null, false);
        $this->code = \Inttegro\ValueHydrator::string($data['code'] ?? null, false);
        $this->profile = \Inttegro\ValueHydrator::array($data['profile'] ?? null, false);
        $this->reference = \Inttegro\ValueHydrator::string($data['reference'] ?? null, true);
        $this->active = \Inttegro\ValueHydrator::bool($data['active'] ?? null, false);
        $this->benefits = \Inttegro\ValueHydrator::array($data['benefits'] ?? null, false);
        $this->promoDefaults = \Inttegro\ValueHydrator::array($data['promo_defaults'] ?? null, false);
        $this->customData = \Inttegro\ValueHydrator::array($data['custom_data'] ?? null, false);
        $this->createdAt = \Inttegro\ValueHydrator::dateTime($data['created_at'] ?? null, false);
        $this->updatedAt = \Inttegro\ValueHydrator::dateTime($data['updated_at'] ?? null, true);
        $this->archivedAt = \Inttegro\ValueHydrator::dateTime($data['archived_at'] ?? null, true);
    }

    public static function fromArray(array $data): static { return new static($data); }
}
