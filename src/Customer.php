<?php

// namespace McBank\Server;

require_once "./src/Customer.php";

class Customer
{
	/**
	 * [$customerID description]
	 * @var [type]
	 */
	private $customerID;
	private $firstName;
	private $lastName;
	private $username;
	private $password;
	private $email;
	private $phone;
	private $address;
	private $dateCreated;

	/**
	 * 
	 */
	// function __construct(argument)
	// {
	// 	// code...
	// }

	/**
	 * getCustomerID()
	 * @return [type]
	 */
	public function getCustomerID() : int {
		return $this->customerID;
	}

	/**
	 * setCustomerID()
	 * @param [type]
	 */
	public function setCustomerID($number) {
		$this->customerID = $number;
	}

	/**
	 * getFirstName()
	 * @return [type]
	 */
	public function getFirstName() : string {
		return $this->firstName;
	}

	/**
	 * setFirstName()
	 * @param [type]
	 */
	public function setFirstName($name) {
		$this->firstName = $name;
	}

	/**
	 * getLastName()
	 * @return [type]
	 */
	public function getLastName() : string {
		return $this->lastName;
	}

	/**
	 * setFirstName()
	 * @param [type]
	 */
	public function setLastName($name) {
		$this->lastName = $name;
	}
}