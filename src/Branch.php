<?php

// namespace McBank\Server;

// use McBank\Server\Bank;

require_once "./src/Bank.php";

/**
 * Branch
 */
class Branch extends Bank
{
	private $branchID;
	private $branchName;
	private $branchAddress;
	private $branchBankID;
	private $dateCreated;
	
	function __construct()
	{
		// code...
	}

	public function setBranchID($id) 
	{
		$this->branchID = $id;
	}

	public function getBranchID() : int 
	{
		return $this->branchID;
	}

	public function setBranchName($name) 
	{
		$this->branchName = $name;
	}

	public function getBranchName() : string 
	{
		return $this->branchName;
	}

	public function setBranchAddress($address) 
	{
		$this->branchAddress = $address;
	}

	public function getBranchAddress() : string 
	{
		return $this->branchAddress;
	}

	public function setBranchBankID($id)
	{
		$this->branchBankID = $id;
	}

	public function getBranchBankID() : int
	{
		return $this->branchBankID;
	}
}