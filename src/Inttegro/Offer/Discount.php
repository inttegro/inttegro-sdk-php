<?php

namespace Inttegro\Offer;

use DateTimeImmutable;

final class Discount extends \Inttegro\DomainValue
{
    public readonly string $id;
    /** @var array<string, mixed> */ public readonly array $profile;
    public readonly ?string $reference;
    /** @var list<array<string, mixed>> */ public readonly array $conditions;
    /** @var list<array<string, mixed>> */ public readonly array $appliesTo;
    /** @var array<string, mixed> */ public readonly array $benefit;
    public readonly bool $active;
    /** @var array<string, string> */ public readonly array $customData;
    public readonly DateTimeImmutable $createdAt;
    public readonly ?DateTimeImmutable $updatedAt;
    public readonly ?DateTimeImmutable $archivedAt;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->id = \Inttegro\ValueHydrator::string($data['id'] ?? null, false);
        $this->profile = \Inttegro\ValueHydrator::array($data['profile'] ?? null, false);
        $this->reference = \Inttegro\ValueHydrator::string($data['reference'] ?? null, true);
        $this->conditions = \Inttegro\ValueHydrator::array($data['conditions'] ?? null, false);
        $this->appliesTo = \Inttegro\ValueHydrator::array($data['applies_to'] ?? null, false);
        $this->benefit = \Inttegro\ValueHydrator::array($data['benefit'] ?? null, false);
        $this->active = \Inttegro\ValueHydrator::bool($data['active'] ?? null, false);
        $this->customData = \Inttegro\ValueHydrator::array($data['custom_data'] ?? null, false);
        $this->createdAt = \Inttegro\ValueHydrator::dateTime($data['created_at'] ?? null, false);
        $this->updatedAt = \Inttegro\ValueHydrator::dateTime($data['updated_at'] ?? null, true);
        $this->archivedAt = \Inttegro\ValueHydrator::dateTime($data['archived_at'] ?? null, true);
    }

    public static function fromArray(array $data): static { return new static($data); }
}
