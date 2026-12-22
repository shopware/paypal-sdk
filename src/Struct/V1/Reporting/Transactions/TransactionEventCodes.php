<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Reporting\Transactions;

/**
 * Event codes delivered in {@see TransactionInfo::getTransactionEventCode()}, as `T<event-group><event-type-code>`.
 * PayPal lists the codes by category, not by event group, so the groups are named after the codes in them.
 *
 * @url https://developer.paypal.com/docs/transaction-search/transaction-event-codes/
 */
final class TransactionEventCodes
{
    /* Event group of the category "Payments received and sent". */
    public const string GROUP_PAYMENTS_RECEIVED_AND_SENT = 'T00';

    /* Event group of the category "Fees". */
    public const string GROUP_FEES = 'T01';

    /* Event group of the category "Transfers". */
    public const string GROUP_TRANSFERS = 'T02';

    /* Event group of the category "Authorizations". */
    public const string GROUP_AUTHORIZATIONS = 'T13';

    /* Event group of the account holds, listed under "Releases". */
    public const string GROUP_ACCOUNT_HOLDS = 'T15';

    /* Event group of the holds, reserves and releases, listed under "Releases", "Reserves" and "Withheld". */
    public const string GROUP_HOLDS_RESERVES_AND_RELEASES = 'T21';

    /* Payment reversal, initiated by PayPal. */
    public const string PAYMENT_REVERSAL = 'T1106';

    /* Payment refund. */
    public const string PAYMENT_REFUND = 'T1107';

    /* Hold on balance for dispute investigation. */
    public const string HOLD_ON_BALANCE_FOR_DISPUTE_INVESTIGATION = 'T1110';

    /* Cancellation of hold for dispute resolution. */
    public const string CANCELLATION_OF_HOLD_FOR_DISPUTE_RESOLUTION = 'T1111';

    /* Payment refund referenced to an authorization transaction. */
    public const string PAYMENT_REFUND_REFERENCED_TO_AUTHORIZATION = 'T1120';

    /* Chargeback. */
    public const string CHARGEBACK = 'T1201';

    /* Chargeback reversal. */
    public const string CHARGEBACK_REVERSAL = 'T1202';

    /* Reimbursement of chargeback. */
    public const string REIMBURSEMENT_OF_CHARGEBACK = 'T1205';

    /* PACMAN representment rejected. */
    public const string PACMAN_REPRESENTMENT_REJECTED = 'T1207';

    /* PACMAN buyer cancellation. */
    public const string PACMAN_BUYER_CANCELLATION = 'T1208';

    /* General authorizations. */
    public const string GENERAL_AUTHORIZATION = 'T1300';

    /* Void of authorizations. */
    public const string VOID_OF_AUTHORIZATION = 'T1302';

    /* Other. */
    public const string OTHER = 'T9900';
}
