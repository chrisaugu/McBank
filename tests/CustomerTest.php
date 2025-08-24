<?php declare(strict_types=1);

// namespace UnitTestFiles\Test;

use PHPUnit\Framework\TestCase;

require_once "./src/Customer.php";

final class CustomerTest extends TestCase
{
    public function testGetCustomerID()
    {
        $account = new Customer();
        $account->setCustomerNumber(22121);
        $accountNumber = $account->getCustomerNumber();

        $this->assertIsObject($account);
        $this->assertIsInt($accountNumber);
    }

    public function testGetBalance(): void
    {
        $account = new Customer();
        $account->setBalance(2.0);
        $accountBalance = $account->getBalance();

        $this->assertIsObject($account);
        $this->assertIsNumeric($accountBalance);
    }

    public function testGetCustomerName()
    {
        $account = new Customer();
        $account->setCustomerName("Joddy Lelesi");
        $accountName = $account->getCustomerName();

        $this->assertIsObject($account);
        $this->assertIsString($accountName);
    }

    public function testGetBranchID()
    {
        $account = new Customer();
        $account->setBranchID(1);
        $branchID = $account->getBranchID();
        // $branch = $account->getBranch();

        $this->assertIsObject($account);
        // $this->assertIsObject($branch);
        $this->assertIsInt($branchID);       
    }
}
