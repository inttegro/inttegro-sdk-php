<?php

namespace Inttegro\Resources;

use Inttegro\HttpClient;
use Inttegro\Offer\Discount;
use Inttegro\Offer\DiscountPage;

/** Automatic discount definition operations. */
final class Discounts
{
    /** Create the resource client with the shared authenticated transport. */
    public function __construct(private HttpClient $http) {}

    /** Create a discount (POST /discounts/create). @param array<string, mixed> $payload */
    public function create(array $payload, ?string $idempotencyKey = null): Discount { return $this->write('/discounts/create', $payload, $idempotencyKey); }
    /** Look up a discount by ID (POST /discounts/lookup). */
    public function lookup(string $discountId): Discount { return $this->http->postResource('/discounts/lookup', Discount::class, 'discount', ['discount_id' => $discountId]); }
    /** Update a discount (POST /discounts/update). @param array<string, mixed> $payload */
    public function update(array $payload, ?string $idempotencyKey = null): Discount { return $this->write('/discounts/update', $payload, $idempotencyKey); }
    /** Page through discounts (POST /discounts/page). @param array<string, mixed> $payload */
    public function page(array $payload): DiscountPage { return $this->http->postResource('/discounts/page', DiscountPage::class, 'page', $payload); }
    /** Archive a discount (POST /discounts/archive). */
    public function archive(string $discountId, ?string $idempotencyKey = null): Discount { return $this->write('/discounts/archive', ['discount_id' => $discountId], $idempotencyKey); }
    /** @param array<string, mixed> $payload */
    private function write(string $path, array $payload, ?string $key): Discount { return $this->http->postResource($path, Discount::class, 'discount', $payload, $key ? ['Idempotency-Key' => $key] : []); }
}
