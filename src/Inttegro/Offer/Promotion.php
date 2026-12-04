<?php

namespace Inttegro\Offer;

use DateTimeImmutable;

final class Promotion extends \Inttegro\DomainValue
{
    public readonly string $id;
    public readonly string $type;
    /** @var array<string, string>|null */ public readonly ?array $coupon;
    /** @var array<string, string>|null */ public readonly ?array $discount;
    /** @var array<string, mixed> */ public readonly array $profile;
    /** @var array<string, mixed> */ public readonly array $schedule;
    /** @var array<string, string> */ public readonly array $activation;
    public readonly int $priority;
    public readonly string $status;
    /** @var array<string, string> */ public readonly array $customData;
    /** @var list<array<string, mixed>> */ public readonly array $scheduleAdjustments;
    public readonly DateTimeImmutable $createdAt;
    public readonly ?DateTimeImmutable $updatedAt;
    public readonly ?DateTimeImmutable $firstActivatedAt;
    public readonly ?DateTimeImmutable $activatedAt;
    public readonly ?DateTimeImmutable $deactivatedAt;
    public readonly ?DateTimeImmutable $archivedAt;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->id = \Inttegro\ValueHydrator::string($data['id'] ?? null, false);
        $this->type = \Inttegro\ValueHydrator::string($data['type'] ?? null, false);
        $this->coupon = \Inttegro\ValueHydrator::array($data['coupon'] ?? null, true);
        $this->discount = \Inttegro\ValueHydrator::array($data['discount'] ?? null, true);
        $this->profile = \Inttegro\ValueHydrator::array($data['profile'] ?? null, false);
        $this->schedule = \Inttegro\ValueHydrator::array($data['schedule'] ?? null, false);
        $this->activation = \Inttegro\ValueHydrator::array($data['activation'] ?? null, false);
        $this->priority = \Inttegro\ValueHydrator::int($data['priority'] ?? null, false);
        $this->status = \Inttegro\ValueHydrator::string($data['status'] ?? null, false);
        $this->customData = \Inttegro\ValueHydrator::array($data['custom_data'] ?? null, false);
        $this->scheduleAdjustments = \Inttegro\ValueHydrator::array($data['schedule_adjustments'] ?? null, false);
        $this->createdAt = \Inttegro\ValueHydrator::dateTime($data['created_at'] ?? null, false);
        $this->updatedAt = \Inttegro\ValueHydrator::dateTime($data['updated_at'] ?? null, true);
        $this->firstActivatedAt = \Inttegro\ValueHydrator::dateTime($data['first_activated_at'] ?? null, true);
        $this->activatedAt = \Inttegro\ValueHydrator::dateTime($data['activated_at'] ?? null, true);
        $this->deactivatedAt = \Inttegro\ValueHydrator::dateTime($data['deactivated_at'] ?? null, true);
        $this->archivedAt = \Inttegro\ValueHydrator::dateTime($data['archived_at'] ?? null, true);
    }

    public static function fromArray(array $data): static { return new static($data); }
}
