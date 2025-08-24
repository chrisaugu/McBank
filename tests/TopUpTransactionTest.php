<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once "./src/TopUpTransaction.php";

final class TopUpTransactionTest extends TestCase
{
	public function testGetTransactionID() {
		$transaction = new TopUpTransaction();
		$transaction->setTransactionID(2);
		$transactionID = $transaction->getTransactionID();

		$this->assertIsObject($transaction);
		$this->assertIsInt($transactionID);
	}

	public function testGetPhoneNumber() {
		$transaction = new TopUpTransaction();
		$transaction->setPhoneNumber(12345678);
		$phoneNumber = $transaction->getPhoneNumber();

		$this->assertIsInt($phoneNumber);
	}

	public function testGetTopUpAmount() {
		$transaction = new TopUpTransaction();
		$transaction->setTopUpAmount(29.1);
		$topUpAmount = $transaction->getTopUpAmount();

		$this->assertIsFloat($topUpAmount);
	}
	
	public function testGetDescription() {
		$transaction = new TopUpTransaction();
		$transaction->setDescription("Hellow");
		$description = $transaction->getDescription();

		$this->assertIsString($description);
	}

	public function testPrintReport() {
		$transaction = new TopUpTransaction();
		$transaction->setTransactionID(2);
		$transaction->setPhoneNumber(12345678);
		$transaction->setTopUpAmount(29.0);
		$transaction->setDescription("Hellow");

		$this->assertIsString($transaction->printReport());
	}
}