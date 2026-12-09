## [Unreleased]

## [16.0.0] - 2026-12-09

- **Breaking:** aligned balance-transaction models to the public contract, including payment amount partitions.

## [15.2.0] - 2026-12-04

- Added typed coupon, discount, and promotion resources covering their complete
  public operation sets.

## [15.1.0] - 2026-12-02

- Added strongly typed payout settings operations for configuring GHS amount
  limits and selecting the balance-transaction aging specification.

## [15.0.0] - 2026-11-23

- **Breaking:** removed provider-specific Chime delivery-event fields and the
  internal email-event ingestion model from the public SDK.
- **Breaking:** removed private document-delivery failure details.
- Replaced known array-shaped request and response data with typed application
  capability, financial-account, payment-method, and document-delivery models.
- Added typed lookup of effective, non-secret Chime delivery settings.

## [14.1.0] - 2026-11-07

- Added typed response-projection metadata with resource-level `pick()` and
  `omit()` selections.
- Restricted idempotency keys to request metadata and the `Idempotency-Key`
  header.

## [14.0.0] - 2026-11-06

- **Breaking:** renamed the children-policy and operating-policy
  balance-transaction aging identifier from `public_id` to `id` to match the
  public API contract.
- Added active children-policy projections to typed application create, lookup,
  and update responses.
- Added immutable version lookup and page history for children and operating
  policies.
- Added typed payout balance-transaction allocation statuses.

## [13.1.0] - 2026-11-05

- Added typed private-beta children-policy lookup and operating-policy create,
  lookup, and versioned update endpoints.
- Added typed operating-policy selection to application create and update,
  together with gated operating-policy projections on application responses.

## [13.0.0] - 2026-10-14

- **Breaking:** replaced the legacy flat payout minimum with typed
  `limits.amount.min` and `limits.amount.max` values.
- **Breaking:** reshaped application placement relationships around a typed
  parent identity.
- Added typed payment and payout capability lookup for the authenticated app.
- Added payment receipt data separately from invoice data.

## [12.0.0] - 2026-10-05

- **Breaking:** replaced the payout status `invalid` with `failed`.
- Added typed payout failure details with a stable reason, caller-safe detail,
  retry guidance, and a separate lifecycle timestamp.
- Added the application-scoped financial-account fingerprint to typed
  responses.

## [11.3.0] - 2026-10-03

- Added typed hosted Buy-page text overrides to Purchase Intent create,
  update, and response models, including explicit default restoration.

## [11.2.2] - 2026-10-02

- Restored the broad Inttegro API description while retaining searchable
  Composer metadata.

## [11.2.1] - 2026-10-02

- Added searchable Composer metadata and clearer GHS checkout and Ghana Mobile
  Money positioning for developers evaluating the SDK.

## [11.2.0] - 2026-10-01

- Added typed fixed and customer-selected catalog price definitions, suggested
  contribution amounts, and order line items that couple a catalog price with
  the amount selected by the customer.

## [11.1.0] - 2026-09-27

- Added the required application-scoped customer fingerprint to typed customer
  responses for possible duplicate-record detection.

## [11.0.0] - 2026-09-23

- Breaking: replaced payout `balanceTransactions` ID strings with typed
  contribution objects containing the source transaction's original amount and
  the exact amount allocated to the payout.
- Added complete payment balance-transaction allocation history together with
  available, pending, and spent amount partitions.

## [10.1.0] - 2026-09-21

- Added typed search across customers, financial accounts, orders, payouts, and
  products, including filters, facets, sorting, cursor pagination, totals, and
  freshness metadata.
- Added typed verification purposes for OTP initiation requests.

## [10.0.0] - 2026-09-16

- Breaking: replaced generic customer address and custom-data arrays with
  native address DTOs and immutable custom-data value objects.
- Added distinct custom-data response, request-input, and merge-patch types so
  open-ended JSON remains supported without ambiguous mutation semantics.

## [9.0.0] - 2026-09-14

- Breaking: replaced payout arrays and generic payloads with named request,
  response, settings, page, error, and destination objects.
- Made `ghs` the explicit supported payout-destination property and exposed
  payout timestamps as `DateTimeImmutable` values.
- Removed server-internal purchase-intent activity response models and exposed
  refund order and cancellation context.

## [8.1.0] - 2026-09-12

- Added opt-in response envelopes that expose status, headers, request IDs,
  retry hints, and response metadata without changing existing resource return
  values.

## [8.0.0] - 2026-09-11

- Breaking: moved resource models and enums from the `Inttegro` root into singular resource namespaces such as `Inttegro\Payment\Payment`, with one public type per file.
- Breaking: removed the obsolete root and plural-namespace compatibility aliases.
- Added focused question and accessor methods for common resource state, actionability, amounts, customers, and payment methods.
- Expanded and automatically verified the API documentation for resource types, enum cases, and client operations.

## [7.0.0] - 2026-09-10

- Breaking: replaced generic arrays with named models for balances, purchase intents, products, payment methods, payments, and orders.
- Breaking: exposed API timestamps as `DateTimeImmutable` values and accepted `DateTimeInterface` values in timestamp request fields.
- Removed legacy order and property compatibility aliases; canonical resource methods and typed camelCase properties are now the only public surface.

## [6.0.1] - 2026-09-08

- Tightened financial-account and payment-method response models to exclude internal platform fields.

## [6.0.0] - 2026-09-08

- Breaking: removed `PurchaseIntent::$applicationId` and `PurchaseIntentMerchant::$appId` so purchase-intent responses no longer expose application identity.
- Documented `camelCase` as the canonical PHP identifier and typed-property convention, with `snake_case` reserved for native request arrays and serialized API data.
- Deprecated legacy snake_case property aliases ahead of their removal in the next major release.
- Added versioned PHP API-reference publishing at `php.inttegro.dev`.

## [5.3.0] - 2026-09-06

- Added opt-in, typed error reporting to application-owned collectors with privacy-safe payloads, stable fingerprints, isolated reporter failures, and no reporting work when unconfigured.

## [5.2.0] - 2026-09-04

- Added vendor-neutral OpenTelemetry spans for logical SDK operations, HTTP attempts, response receipt, decoding, and safe failure categories.
- Added W3C trace-context propagation plus global or per-client tracer-provider and propagator configuration.
- Kept request bodies, credentials, resource identifiers, dynamic URLs, and exception details out of telemetry.

## [5.1.0] - 2026-09-03

- Added focused `Inttegro\Wallets` and `Inttegro\BankAccounts` namespaces for financial-account variants.
- Preserved the generated root value types as compatibility aliases.

## [5.0.0] - 2026-09-03

- Breaking: removed the generic `Inttegro\Enums` namespace and exposed native backed enums directly from `Inttegro`.

## [4.0.0] - 2026-09-03

- Breaking: renamed order-prefixed payment value objects to semantic `Payment`, `PaymentAttempt`, `PaymentMethodSnapshot`, and payment payout-configuration types.
- Added focused money amount and inline price types for request and response contracts.
- Preserved direct domain returns from every resource method; transport envelopes remain internal.

## [3.0.1] - 2026-09-03

- Corrected the user agent, README, and resource examples to show direct domain return values.

## [3.0.0] - 2026-09-03

- Breaking: resource methods now return immutable, typed domain value objects and pages instead of response wrappers and arrays.
- Removed the public response object and response-oriented order types.
- Named the shared immutable base `DomainValue` so domain types do not inherit from an object- or model-oriented public abstraction.
- Renamed payment result status constants to `PaymentResultStatus`.

## [2.0.0] - 2026-09-02

- Breaking: moved order domain types from `Inttegro\Models` to the root `Inttegro` namespace.

## [1.0.0] - 2026-09-01

- Breaking: renamed the package, namespace, and base exception to `inttegro/sdk`, `Inttegro`, and `InttegroError`.
- Aligned package metadata, examples, and the transport user agent with the public Inttegro service name.
