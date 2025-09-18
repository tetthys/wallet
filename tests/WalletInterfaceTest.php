<?php
// tests/WalletInterfaceTest.php

declare(strict_types=1);

use Tetthys\Wallet\Contracts\WalletInterface;
use Tetthys\Wallet\Exceptions\{
    AddressCreationException,
    BalanceQueryException,
    DepositQueryException,
    AddressValidationException,
    TransferException
};

beforeEach(function () {
    // Dummy implementation just for testing contract expectations
    $this->wallet = new class implements WalletInterface {
        public function createAddress(?string $label = null): string
        {
            if ($label === 'fail') {
                throw new AddressCreationException("cannot create");
            }
            return 'dummy-address-' . ($label ?? uniqid());
        }

        public function getAvailableBalance(): string
        {
            return "1.2345";
        }

        public function getReceivedAmount(string $address): string
        {
            if ($address === 'bad') {
                throw new DepositQueryException("cannot query");
            }
            return "0.5000";
        }

        public function validateAddress(string $address): bool
        {
            if ($address === 'bad') {
                throw new AddressValidationException("invalid");
            }
            return str_starts_with($address, 'dummy-address');
        }

        public function transferMany(iterable $transfers, array $options = []): string
        {
            foreach ($transfers as $t) {
                if (!isset($t['to'], $t['amount'])) {
                    throw new TransferException("invalid transfer shape");
                }
            }
            return 'txid-123456';
        }
    };
});

it('creates a new address', function () {
    $addr = $this->wallet->createAddress('customer:1');
    expect($addr)->toStartWith('dummy-address');
});

it('throws on failed address creation', function () {
    $this->wallet->createAddress('fail');
})->throws(AddressCreationException::class);

it('returns available balance as string', function () {
    $balance = $this->wallet->getAvailableBalance();
    expect($balance)->toBeString()
        ->and((float) $balance)->toBeGreaterThan(0);
});

it('returns received amount for address', function () {
    $amount = $this->wallet->getReceivedAmount('dummy-address-abc');
    expect($amount)->toBe("0.5000");
});

it('throws when deposit query fails', function () {
    $this->wallet->getReceivedAmount('bad');
})->throws(DepositQueryException::class);

it('validates good addresses', function () {
    $valid = $this->wallet->validateAddress('dummy-address-xyz');
    expect($valid)->toBeTrue();
});

it('throws when validation fails', function () {
    $this->wallet->validateAddress('bad');
})->throws(AddressValidationException::class);

it('transfers to many recipients', function () {
    $txid = $this->wallet->transferMany([
        ['to' => 'addr1', 'amount' => '0.1'],
        ['to' => 'addr2', 'amount' => '0.2'],
    ]);
    expect($txid)->toStartWith('txid-');
});

it('throws on invalid transfer shape', function () {
    $this->wallet->transferMany([
        ['to' => 'addr1'] // missing amount
    ]);
})->throws(TransferException::class);
