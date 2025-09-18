<?php
// src/Contracts/WalletInterface.php

declare(strict_types=1);

namespace Tetthys\Wallet\Contracts;

use Tetthys\Wallet\Exceptions\AddressCreationException;
use Tetthys\Wallet\Exceptions\BalanceQueryException;
use Tetthys\Wallet\Exceptions\DepositQueryException;
use Tetthys\Wallet\Exceptions\TransferException;
use Tetthys\Wallet\Exceptions\AddressValidationException;

/**
 * Minimal, asset-agnostic wallet contract.
 *
 * Design notes:
 * - Amounts must be decimal strings (e.g., "0.015" or base-unit "1500000000000000000").
 * - Implementations may target coins (BTC/ETH) or tokens (ERC-20, etc.).
 * - Options bag leaves room for fee policies, memos, nonces, etc.
 */
interface WalletInterface
{
    /**
     * Create a new receiving address on the current asset/network.
     *
     * @param  string|null $label Optional human label or account tag.
     * @return string             Fresh address string.
     * @throws AddressCreationException
     */
    public function createAddress(?string $label = null): string;

    /**
     * Get confirmed, spendable balance for the wallet/account.
     *
     * @return string  Decimal string amount (human or base unit, per implementation doc).
     * @throws BalanceQueryException
     */
    public function getAvailableBalance(): string;

    /**
     * Get total confirmed amount received by a specific address.
     *
     * @param  string $address
     * @return string  Decimal string amount.
     * @throws DepositQueryException
     */
    public function getReceivedAmount(string $address): string;

    /**
     * Validate address format for the current asset/network.
     *
     * @param  string $address
     * @return bool   true if syntactically valid for this chain; false otherwise.
     * @throws AddressValidationException
     */
    public function validateAddress(string $address): bool;

    /**
     * Send funds to multiple recipients in one transaction if supported.
     *
     * @param  iterable<array{to:string, amount:string, memo?:string}> $transfers
     *         - to:     destination address
     *         - amount: decimal string
     *         - memo?:  optional memo/tag (e.g., XRP destination tag, memo text)
     * @param  array{
     *           fee_rate?: string,
     *           subtract_fee_from?: list<int>,
     *           nonce?: string,
     *           gas_limit?: string
     *         } $options Optional implementation-specific knobs.
     * @return string  Transaction id/hash.
     * @throws TransferException
     */
    public function transferMany(iterable $transfers, array $options = []): string;
}
