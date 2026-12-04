<?php

namespace Inttegro\Resources;

use Inttegro\HttpClient;
use Inttegro\Offer\Promotion;
use Inttegro\Offer\PromotionPage;

/** Promotion publication and lifecycle operations. */
final class Promotions
{
    /** Create the resource client with the shared authenticated transport. */
    public function __construct(private HttpClient $http) {}

    /** Create a promotion (POST /promos/create). @param array<string, mixed> $payload */
    public function create(array $payload, ?string $idempotencyKey = null): Promotion { return $this->write('/promos/create', $payload, $idempotencyKey); }
    /** Look up a promotion by ID (POST /promos/lookup). */
    public function lookup(string $promoId): Promotion { return $this->http->postResource('/promos/lookup', Promotion::class, 'promo', ['promo_id' => $promoId]); }
    /** Update a promotion (POST /promos/update). @param array<string, mixed> $payload */
    public function update(array $payload, ?string $idempotencyKey = null): Promotion { return $this->write('/promos/update', $payload, $idempotencyKey); }
    /** Page through promotions (POST /promos/page). @param array<string, mixed> $payload */
    public function page(array $payload): PromotionPage { return $this->http->postResource('/promos/page', PromotionPage::class, 'page', $payload); }
    /** Activate a promotion (POST /promos/activate). */
    public function activate(string $promoId, ?string $idempotencyKey = null): Promotion { return $this->action('/promos/activate', $promoId, $idempotencyKey); }
    /** Deactivate a promotion (POST /promos/deactivate). */
    public function deactivate(string $promoId, ?string $idempotencyKey = null): Promotion { return $this->action('/promos/deactivate', $promoId, $idempotencyKey); }
    /** Adjust a promotion schedule (POST /promos/adjust_schedule). @param array<string, mixed> $payload */
    public function adjustSchedule(array $payload, ?string $idempotencyKey = null): Promotion { return $this->write('/promos/adjust_schedule', $payload, $idempotencyKey); }
    /** Archive a promotion (POST /promos/archive). */
    public function archive(string $promoId, ?string $idempotencyKey = null): Promotion { return $this->action('/promos/archive', $promoId, $idempotencyKey); }
    private function action(string $path, string $promoId, ?string $key): Promotion { return $this->write($path, ['promo_id' => $promoId], $key); }
    /** @param array<string, mixed> $payload */
    private function write(string $path, array $payload, ?string $key): Promotion { return $this->http->postResource($path, Promotion::class, 'promo', $payload, $key ? ['Idempotency-Key' => $key] : []); }
}
