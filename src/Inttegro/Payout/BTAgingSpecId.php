<?php

namespace Inttegro\Payout;

/** Supported balance-transaction aging rule identifiers for payouts. */
enum BTAgingSpecId: string
{
    /** Wire value: `bt_aging_spec_immediate`. */
    case Immediate = 'bt_aging_spec_immediate';
    /** Wire value: `bt_aging_spec_24_hourly`. */
    case Hourly24 = 'bt_aging_spec_24_hourly';
    /** Wire value: `bt_aging_spec_48_hourly`. */
    case Hourly48 = 'bt_aging_spec_48_hourly';
    /** Wire value: `bt_aging_spec_168_hourly`. */
    case Hourly168 = 'bt_aging_spec_168_hourly';
}
