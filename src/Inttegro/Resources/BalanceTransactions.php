<?php

namespace Inttegro\Resources;

use Inttegro\HttpClient;

/**
 * Balance transactions resource for payment-, refund-, and payout-sourced merchant balance entries.
 *
 * The type describes the semantic source, not accounting direction, and exactly one
 * matching payment_id, refund_id, or payout_id is present.
 *
 * @see https://studio.inttegro.com/balance-transactions for detailed guide
 */
class BalanceTransactions
{
    private HttpClient $http;

    /**
     * Creates the balance transactions resource client.
     *
     * @param HttpClient $http Shared authenticated HTTP transport used by this resource client.
     */
    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Retrieve one transaction with required id, type, order_id, amount, and created_at. When type is payment the response has payment_id; when refund it has refund_id.
     *
     * Sends the documented request through the shared authenticated transport and hydrates the
     * successful response into the declared return type.
     *
     * @param string $transactionId Unique identifier of the transaction.
     * @return \Inttegro\BalanceTransaction\BalanceTransaction The requested balance transaction.
     */
    public function lookup(string $transactionId): \Inttegro\BalanceTransaction\BalanceTransaction
    {
        return $this->http->postResource('/balance_transactions/lookup', \Inttegro\BalanceTransaction\BalanceTransaction::class, 'transaction', ['transaction_id' => $transactionId]);
    }

    /**
     * Retrieve a paginated list of balance transactions.
     *
     * Returns transactions sorted by created_at in descending order (most recent first).
     * Required transaction fields are id, type, order_id, amount, and created_at. Optional
     * payout_id, available_at, claimed_at, and paid_at are included when applicable.
     *
     * @param array<string, mixed> $payload Pagination parameters (optional)
     *   - page_number: int - Page index (default: 1); explicit 0 requests an empty page
     *   - page_size: int - Results per page (1-256, default: 20)
     *
     * @return \Inttegro\BalanceTransaction\Page Paginated transaction list with page details
     *
     * @example Get recent balance transactions
     * ```php
     * $page = $client->balanceTransactions->page([
     *     'page_number' => 0,
     *     'page_size' => 25
     * ]);
     *
     * echo "Page {$page->number} contains {$page->size} transactions\n";
     *
     * foreach ($page->transactions as $txn) {
     *     $sourceId = $txn->type === 'payment' ? $txn->paymentId : $txn->refundId;
     *     echo "Transaction {$txn->id} ({$txn->type} {$sourceId}): "
     *         . "{$txn->amount->value} {$txn->amount->currency}\n";
     * }
     * ```
     *
     * @see https://studio.inttegro.com/balance-transactions for balance transaction guide
     * @see https://studio.inttegro.com/pagination for pagination guide
     */
    public function page(array $payload = []): \Inttegro\BalanceTransaction\Page
    {
        // The API requires both pagination keys. array_key_exists preserves an
        // explicit page_number of zero, which requests an empty page.
        if (!array_key_exists('page_number', $payload) || $payload['page_number'] === null) {
            $payload['page_number'] = 1;
        }
        if (!array_key_exists('page_size', $payload) || $payload['page_size'] === null) {
            $payload['page_size'] = 20;
        }
        return $this->http->postResource('/balance_transactions/page', \Inttegro\BalanceTransaction\Page::class, 'page', $payload);
    }
}
