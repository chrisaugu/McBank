<?php

// namespace McBank\Server;

require_once "./src/Account.php";

/**
 * Transaction
 */
class Transaction
{
	private $transactionID;
	private $description;
	private $senderAccountNo;
	private $receiverAccountNo;
	private $transferAmount;
	
	function __construct()
	{
		// code...
	}

	public function getTransactionID() : int 
	{
		return $this->transactionID;
	}

	public function setTransactionID($id) 
	{
		$this->transactionID = $id;
	}
	
	public function getDescription() : string 
	{
		return $this->description;
	}
	
	public function setDescription($description) 
	{
		$this->description = $description;
	}
	
	public function getSenderAccountNo() : int 
	{
		return $this->senderAccountNo;
	}
	
	public function setSenderAccountNo($accountNumber) 
	{
		$this->senderAccountNo = $accountNumber;
	}
	
	public function getReceiverAccountNo() : int 
	{
		return $this->receiverAccountNo;
	}
	
	public function setReceiverAccountNo($accountNumber) 
	{
		$this->receiverAccountNo = $accountNumber;
	}
	
	public function getTransferAmount() : float 
	{
		return $this->transferAmount;
	}

	public function setTransferAmount($amount) 
	{
		$this->transferAmount = $amount;
	}

	public function printReport() : string 
	{
		return "";
	}
}