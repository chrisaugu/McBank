<?php

// namespace McBank\Server;

require_once "./src/Account.php";

/**
 * 
 * TopUpTransaction topup = new TopUpTransaction();
 * topup->setPhoneNumber(70523228);
 * topup->setTopUpAmount(3.0);
 * topup->commitTransaction();
 */
class TransactionalAccount extends Account
{
	
	function __construct()
	{
		// code...
	}
}