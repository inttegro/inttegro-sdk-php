<?php

namespace Inttegro\Resources;

use Inttegro\HttpClient;

/**
 * Payouts resource for managing automatic settlements and balance withdrawals.
 *
 * Payouts transfer funds from your Inttegro balance to configured financial accounts.
 * Control payout schedules, set currency-specific destinations, and enable foreign exchange conversion.
 *
 * @see https://studio.inttegro.com/payouts for detailed guides
 */
class Payouts
{
    private HttpClient $http;

    /**
     * Creates the payouts resource client.
     *
     * @param HttpClient $http Shared authenticated HTTP transport used by this resource client.
     */
    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Configure which financial account receives payouts for each currency.
     *
     * Maps currency codes to financial account IDs. Each account must support push operations
     * and match the currency it's assigned to. Only balance transactions that have aged at least
     * 168 hours (7 days) are included in payouts.
     *
     * @param \Inttegro\Payout\Destinations $destinations Supported destination assignments.
     *
     * @return \Inttegro\Payout\SettingsMutation Updated payout settings
     *
     * @example Set payout destinations
     * ```php
     * $settings = $client->payouts->setDestinations(
     *     new \Inttegro\Payout\Destinations(['ghs' => 'fa_mtnmomo_account'])
     * );
     * echo "GHS payouts go to {$settings->destinations?->ghs}\n";
     * ```
     *
     * @see https://studio.inttegro.com/manage-payout-destinations for payout destination guide
     */
    public function setDestinations(\Inttegro\Payout\Destinations $destinations): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/set_destinations', \Inttegro\Payout\SettingsMutation::class, 'settings', ['destinations' => $destinations->toArray()]);
    }

    /**
     * Update the inclusive payout amount range for GHS.
     *
     * Amounts are integral minor units, so `25000` represents GHS 250.00. The minimum
     * must not exceed the maximum, and both values must be permitted by the application's
     * operating policy.
     *
     * @param \Inttegro\Payout\SetLimitsRequest $payload Typed currency-specific limits to apply.
     * @return \Inttegro\Payout\SettingsMutation Effective payout settings after the update.
     */
    public function setLimits(\Inttegro\Payout\SetLimitsRequest $payload): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/set_limits', \Inttegro\Payout\SettingsMutation::class, 'settings', $payload->toArray());
    }

    /**
     * Select when balance transactions become eligible for future payouts.
     *
     * The selected canonical rule must be permitted by the application's operating policy.
     * Changing it does not rewrite payouts that have already been created.
     *
     * @param \Inttegro\Payout\SetBTAgingSpecRequest $payload Canonical aging rule to apply.
     * @return \Inttegro\Payout\SettingsMutation Effective payout settings after the update.
     */
    public function setBTAgingSpec(\Inttegro\Payout\SetBTAgingSpecRequest $payload): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/set_bt_aging_spec', \Inttegro\Payout\SettingsMutation::class, 'settings', $payload->toArray());
    }

    /**
     * Retrieve current payout configuration including schedule and destination accounts.
     *
     * Returns the payout schedule (automatic or manual) and the financial accounts configured
     * for each currency. Use this to display current settings to users or verify configuration.
     *
     * @return \Inttegro\Payout\SettingsLookup Payout settings with schedule and destinations
     *
     * @example Get payout settings
     * ```php
     * $settings = $client->payouts->settings();
     * echo "Schedule: {$settings->schedule?->name}\n";
     * echo "Type: {$settings->schedule?->type}\n";
     * ```
     *
     * @see https://studio.inttegro.com/payouts for payout overview
     */
    public function settings(): \Inttegro\Payout\SettingsLookup
    {
        return $this->http->postResource('/payouts/settings', \Inttegro\Payout\SettingsLookup::class, 'settings', []);
    }

    /**
     * Switch payout schedule to manual mode, stopping automatic weekly transfers.
     *
     * When automatic payouts are disabled, you control when funds are transferred to your
     * financial accounts. Use the schedule endpoint to trigger payouts on-demand. Useful for
     * marketplace platforms or when you need explicit control over cash flow timing.
     *
     * @return \Inttegro\Payout\SettingsMutation Updated payout settings with manual schedule
     *
     * @example Disable automatic payouts
     * ```php
     * $settings = $client->payouts->disableAutomatic();
     * if ($settings->schedule?->type === 'manual') {
     *     echo "Automatic payouts disabled. You now control payout timing.\n";
     * }
     * ```
     *
     * @see https://studio.inttegro.com/disable-automatic-payouts for manual payout guide
     */
    public function disableAutomatic(): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/disable', \Inttegro\Payout\SettingsMutation::class, 'settings', []);
    }

    /**
     * Enable automatic payouts.
     *
     * Sends the documented request through the shared authenticated transport and hydrates the
     * successful response into the declared return type.
     *
     * @return \Inttegro\Payout\SettingsMutation The resulting settings mutation.
     */
    public function enableAutomatic(): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/enable', \Inttegro\Payout\SettingsMutation::class, 'settings', []);
    }

    /**
     * Enable foreign exchange conversion for multi-currency payouts.
     *
     * When FX is enabled, you can receive payouts in a different currency than your balance
     * currency. Inttegro converts funds at market rates during payout execution.
     *
     * @return \Inttegro\Payout\SettingsMutation Updated payout settings
     *
     * @example Enable FX payouts
     * ```php
     * $result = $client->payouts->enableFx();
     * echo "FX conversion enabled for payouts\n";
     * ```
     *
     * @see https://studio.inttegro.com/enable-fx-payouts for FX payout guide
     */
    public function enableFx(): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/enable_fx', \Inttegro\Payout\SettingsMutation::class, 'settings', []);
    }

    /**
     * Disable foreign exchange conversion for payouts.
     *
     * After disabling FX, payouts will only be sent in currencies matching your balance currencies.
     * Any financial accounts configured for non-matching currencies will not receive payouts.
     *
     * @return \Inttegro\Payout\SettingsMutation Updated payout settings
     *
     * @example Disable FX payouts
     * ```php
     * $result = $client->payouts->disableFx();
     * echo "FX conversion disabled. Payouts will match balance currencies.\n";
     * ```
     *
     * @see https://studio.inttegro.com/payouts-fx-conversion for FX details
     */
    public function disableFx(): \Inttegro\Payout\SettingsMutation
    {
        return $this->http->postResource('/payouts/disable_fx', \Inttegro\Payout\SettingsMutation::class, 'settings', []);
    }

    /**
     * Retrieve a paginated list of payout history.
     *
     * Returns payouts sorted by initiated_at in descending order (most recent first).
     * Each payout includes amount, currency, destination account, status, and execution timestamps.
     *
     * @param \Inttegro\Payout\PageRequest $payload Typed pagination parameters.
     *
     * @return \Inttegro\Payout\Page Paginated payout list with page details
     *
     * @example Get recent payouts
     * ```php
     * $page = $client->payouts->page(new \Inttegro\Payout\PageRequest([
     *     'page_number' => 1,
     *     'page_size' => 20
     * ]));
     *
     * echo "Page {$page->number} contains {$page->size} payouts\n";
     *
     * foreach ($page->payouts ?? [] as $payout) {
     *     echo "Payout {$payout->id}: {$payout->amount?->value} {$payout->amount?->currency}\n";
     * }
     * ```
     *
     * @see https://studio.inttegro.com/pagination for pagination guide
     * @see https://studio.inttegro.com/payouts for payout overview
     */
    public function page(\Inttegro\Payout\PageRequest $payload): \Inttegro\Payout\Page
    {
        return $this->http->postResource('/payouts/page', \Inttegro\Payout\Page::class, 'page', $payload->toArray());
    }

    /** Search payouts with a typed resource-local query. */
    public function search(\Inttegro\ResourceSearchRequest $payload): \Inttegro\ResourceSearchPage
    {
        return $this->http->postResource('/payouts/search', \Inttegro\ResourceSearchPage::class, 'search', $payload->toArray());
    }

    /**
     * Schedule a payout to a financial account.
     *
     * Sends the documented request through the shared authenticated transport and hydrates the
     * successful response into the declared return type.
     *
     * @param \Inttegro\Payout\ScheduleRequest $payload Typed destination, amount, reference, and execution fields.
     * @return \Inttegro\Payout\Payout The resulting payout.
     */
    public function schedule(\Inttegro\Payout\ScheduleRequest $payload): \Inttegro\Payout\Payout
    {
        return $this->http->postResource('/payouts/schedule', \Inttegro\Payout\Payout::class, 'payout', $payload->toArray());
    }

    /**
     * Lookup a payout by ID.
     *
     * Sends the documented request through the shared authenticated transport and hydrates the
     * successful response into the declared return type.
     *
     * @param string $payoutId Unique identifier of the payout.
     * @return \Inttegro\Payout\Payout The requested payout.
     */
    public function lookup(string $payoutId): \Inttegro\Payout\Payout
    {
        return $this->http->postResource('/payouts/lookup', \Inttegro\Payout\Payout::class, 'payout', ['payout_id' => $payoutId]);
    }

    /**
     * Cancel a scheduled payout before execution.
     *
     * Only payouts with `scheduled` status and future execution windows can be canceled.
     *
     * @param string $payoutId Scheduled payout ID
     *
     * @return \Inttegro\Payout\Payout Canceled payout payload
     */
    public function cancel(string $payoutId): \Inttegro\Payout\Payout
    {
        return $this->http->postResource('/payouts/cancel', \Inttegro\Payout\Payout::class, 'payout', ['payout_id' => $payoutId]);
    }
}
