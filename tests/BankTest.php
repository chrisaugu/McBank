<?php declare(strict_types=1);

// namespace McBank\Server;

use PHPUnit\Framework\TestCase;
// use McBank\Server\Bank;

require_once "./src/Bank.php";

final class BankTest extends TestCase
{
    public function testGetBankID()
    {
        $bank = new Bank();
        $bank->setBankID(2);
        $bankNumber = $bank->getBankID();

        $this->assertIsNumeric($bankNumber);
    }

    public function testGetBankName(): void
    {
        $bank = new Bank();
        $bank->setBankName("BSP");
        $bankName = $bank->getBankName();

        $this->assertIsObject($bank);
        $this->assertIsString($bankName);
    }

    public function testSetBankName()
    {
        $bank = new Bank();
        $bank->setBankName("BSP");
        $bankName = $bank->getBankName();

        $this->assertIsObject($bank);
        $this->assertIsString($bankName);
    }

    public function testGetBankAddress()
    {
        $bank = new Bank();
        $bank->setBankAddress("BSP");
        $bankAddress = $bank->getBankAddress();

        $this->assertIsObject($bank);
        $this->assertIsString($bankAddress);
    }
    public function testGetDateCreated()
    {
        $bank = new Bank();
        $bank->setDateCreated("02/02/2023");
        $dateCreated = $bank->getDateCreated();

        $this->assertIsObject($bank);
        $this->assertIsString($dateCreated);
    }
}