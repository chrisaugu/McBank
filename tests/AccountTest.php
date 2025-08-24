<?php declare(strict_types=1);

// namespace McBank\Test;

use PHPUnit\Framework\TestCase;

// use McBank\Server\Account;
require_once "./src/Account.php";

final class AccountTest extends TestCase
{
    public function testGetAccountNumber()
    {
        $account = new Account();
        $account->setAccountNumber(22121);
        $accountNumber = $account->getAccountNumber();

        $this->assertIsObject($account);
        $this->assertIsInt($accountNumber);
    }

    public function testGetBalance(): void
    {
        $account = new Account();
        $account->setBalance(2.0);
        $accountBalance = $account->getBalance();

        $this->assertIsObject($account);
        $this->assertIsNumeric($accountBalance);
    }

    public function testGetAccountName()
    {
        $account = new Account();
        $account->setAccountName("Joddy Lelesi");
        $accountName = $account->getAccountName();

        $this->assertIsObject($account);
        $this->assertIsString($accountName);
    }

    public function testGetBranchID()
    {
        $account = new Account();
        $account->setBranchID(1);
        $branchID = $account->getBranchID();
        // $branch = $account->getBranch();

        $this->assertIsObject($account);
        // $this->assertIsObject($branch);
        $this->assertIsInt($branchID);       
    }
}
