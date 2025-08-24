<?php

// namespace McBank\Server;

require_once "./src/Account.php";

/**
 * 
 */
class SavingsAccount extends Account
{
	
	function __construct($interestRate)
	{
		parent::__construct($interestRate);
		$this->interestRate = $interestRate;
	}

	public function setInterestRate($interestRate)
	{
		$this->interestRate = $interestRate;
	}

	public function addInterest($rate) {
	{
		// calculate interest
		$interest = $this->interestRate * $this->getBalance();
		// deposit interest to the balance
		$this->deposit($interest);
	}
}

