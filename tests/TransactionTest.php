<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once "./src/Transaction.php";

final class TransactionTest extends TestCase
{
	public function testGetTransactionID() {
		$transaction = new Transaction();
		$transaction->setTransactionID(2);
		$transactionID = $transaction->getTransactionID();

		$this->assertIsObject($transaction);
		$this->assertIsInt($transactionID);
	}
	
	public function testGetDescription() {
		$transaction = new Transaction();
		$transaction->setDescription("Hellow");
		$description = $transaction->getDescription();

		$this->assertIsString($description);
	}
	
	public function testGetSenderAccountNo() {
		$transaction = new Transaction();
		$transaction->setSenderAccountNo(1);
		$senderAccountNo = $transaction->getSenderAccountNo();

		$this->assertIsInt($senderAccountNo);
	}
	
	public function testGetReceiverAccountNo() {
		$transaction = new Transaction();
		$transaction->setReceiverAccountNo(2);
		$receiverAccountNo = $transaction->getReceiverAccountNo();

		$this->assertIsInt($receiverAccountNo);
	}
	
	public function testGetTransferAmount() {
		$transaction = new Transaction();
		$transaction->setTransferAmount(29.1);
		$transferAmount = $transaction->getTransferAmount();

		$this->assertIsFloat($transferAmount);
	}

	public function testPrintReport() {
		$transaction = new Transaction();
		$transaction->setTransactionID(2);
		$transaction->setDescription("Hellow");
		$transaction->setSenderAccountNo(1);
		$transaction->setReceiverAccountNo(2);
		$transaction->setTransferAmount(29.0);

		$this->assertIsString($transaction->printReport());
	}
}