<?php

namespace Inttegro\Resources;

use Inttegro\HttpClient;
use Inttegro\Offer\Coupon;
use Inttegro\Offer\CouponPage;

/** Coupon definition operations. */
final class Coupons
{
    /** Create the resource client with the shared authenticated transport. */
    public function __construct(private HttpClient $http) {}

    /** Create a coupon (POST /coupons/create). @param array<string, mixed> $payload */
    public function create(array $payload, ?string $idempotencyKey = null): Coupon
    {
        return $this->write('/coupons/create', $payload, $idempotencyKey);
    }

    /** Look up a coupon by ID (POST /coupons/lookup). */
    public function lookup(string $couponId): Coupon
    {
        return $this->http->postResource('/coupons/lookup', Coupon::class, 'coupon', ['coupon_id' => $couponId]);
    }

    /** Update a coupon (POST /coupons/update). @param array<string, mixed> $payload */
    public function update(array $payload, ?string $idempotencyKey = null): Coupon
    {
        return $this->write('/coupons/update', $payload, $idempotencyKey);
    }

    /** Page through coupons (POST /coupons/page). @param array<string, mixed> $payload */
    public function page(array $payload): CouponPage
    {
        return $this->http->postResource('/coupons/page', CouponPage::class, 'page', $payload);
    }

    /** Archive a coupon (POST /coupons/archive). */
    public function archive(string $couponId, ?string $idempotencyKey = null): Coupon
    {
        return $this->write('/coupons/archive', ['coupon_id' => $couponId], $idempotencyKey);
    }

    /** @param array<string, mixed> $payload */
    private function write(string $path, array $payload, ?string $key): Coupon
    {
        return $this->http->postResource($path, Coupon::class, 'coupon', $payload, $key ? ['Idempotency-Key' => $key] : []);
    }
}
