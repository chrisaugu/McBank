<?php

// namespace McBank\Server;

require_once "./src/Customer.php";
require_once "./src/Transaction.php";

class Account
{
	/**
	 * [$accountNumber description]
	 * @var [type]
	 */
	private $accountNumber;
	private $accountName;
	private $accountBalance;
	private $accountType;
	private $branchID;
	private $dateCreated;

	private $db;
	private Transaction $transaction;


	// hello 
	// enum AccountType {
	// 	case SavingsAccount = 1;
	// 	case TransactionAccount = 2;
	// 	case TermDepositAccount = 3;
	// }
	
	/**
	 * 
	 */
	public function __construct()
	{
		$this->db = new Database();
		$this->transaction = new Transaction();

	}

	public function __destruct() {
		$this->db->close();
	}

	/**
	 * getAccountNumber()
	 * @return [type]
	 */
	public function getAccountNumber() : int {
		return $this->accountNumber;
	}

	/**
	 * getAccountNumber()
	 * @param [type]
	 */
	public function setAccountNumber($number) {
		$this->accountNumber = $number;
	}

	/**
	 * getBalance()
	 * view current balance
	 * @return [type]
	 */
	public function getBalance() : float {
		return $this->balance;
	}

	/**
	 * setBalance()
	 * deposit money into account
	 * @param [type]
	 */
	public function setBalance($amount) {
		$this->balance += $amount;
	}

	/**
	 * getAccountName()
	 * @return [type]
	 */
	public function getAccountName() : string {
		return $this->accountName;
	}

	/**
	 * getAccountName()
	 * @param [type]
	 */
	public function setAccountName($name) {
		$this->accountName = $name;
	}

	/**
	 * getBranchID()
	 * @return [type]
	 */
	public function getBranchID() : int {
		return $this->branchID;
	}

	/**
	 * setBranchID()
	 * @param [type]
	 */
	public function setBranchID($id) {
		$this->branchID = $id;
	}

	public function getBranch()
	{
		return $this->accountBranch;	
	}

	// private $_model_data;

	// public function __call($name, $value = null) {
	//     if (strpos($name, 'get') === 0) {
	//         $attribute = substr($name, 3);
	//         return $this->_model_data[$attribute];
	//     } else if (strpos($name, 'set') === 0) {
	//         $attribute = substr($name, 3);
	//         $this->_model_data[$attribute] = $value;
	//     }
	// }
	
	public function createAccount() {
		$account = new Account();
		$account->setAccountName("");
	}
}