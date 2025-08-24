<?php

// namespace McBank\Server;

require_once "./include/db.php";
// require_once "./src/Database.php";
require_once "./src/Account.php";
require_once "./src/Transaction.php";
require_once "./src/DatabaseInterface.php";

/**
 * Transaction
 * 
 * TopUpTransaction topup = new TopUpTransaction();
 * topup->setPhoneNumber(70523228);
 * topup->setTopUpAmount(3.0);
 * topup->commitTransaction();
 */
class TopUpTransaction extends Transaction implements DatabaseInterface
{
	private int $phoneNumber;
	private float $topUpAmount;
	private string $description;
	private string $senderAccountNumber;
	private string $receiverAccountNumber;
	private string $dateCreated;
	private string $transferType;

	private string $database;
	private string $sqlQuery;

	function __construct()
	{
		$this->database = new Database();
	}

	public function getPhoneNumber() : int 
	{
		if (!$this->phoneNumber) {
			throw new Exception("Error Processing Request", 1);
			
		}
		$this->sql = "SELECT phoneNumber, accountNumber FROM `account` WHERE phoneNumber = '$phoneNumber';";
		return $this->phoneNumber;
	}

	public function setPhoneNumber($id) 
	{
		$this->phoneNumber = $id;
	}
	
	public function getTopUpAmount() : float 
	{
		return $this->topUpAmount;
	}
	
	public function setTopUpAmount($topUpAmount) 
	{
		$this->topUpAmount = $topUpAmount;
		$this->sql = "";
	}
	
	public function getDescription() : string 
	{
		return $this->description;
	}
	
	public function setDescription($description) 
	{
		$this->description = $description;
	}

	public function printReport() : string 
	{
		return "";
	}

	public function transfer()
	{
		$this->sql = "";

	}

	public function commit(): int
	{
		$this->sql = "
					SELECT
						C.phone
					FROM
						`transaction` T
					JOIN `account` A ON
						A.accountNumber = T.senderAccountNumber
					JOIN `customer` C ON
						C.customerID = A.customerID
				";
		$connection->query($this->sqlQuery);
		return 1; // if successful, return 0 otherwise
	}
}