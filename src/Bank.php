<?php

// namespace McBank\Server;

/**
 * 
 */
class Bank
{
	private $bankID;
	private $bankName;
	private $bankAddress;
	private $dateCreated;

	public function setBankID($id)
	{
		$this->bankID = $id;
	}

	public function getBankID()
	{
		return $this->bankID;
	}

	/**
	 * getBankName
	 */
	public function getBankName() : string {
		return $this->bankName;
	}

	public function setBankName($name) {
		$this->bankName = $name;
	}

	public function getBankAddress() : string {
		return $this->bankAddress;
	}

	public function setBankAddress($address) {
		$this->bankAddress = $address;
	}

	public function setDateCreated($date) {
		$this->dateCreated = $date;
	}

	public function getDateCreated() : string {
		return $this->dateCreated;
	}

}