<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once "./src/Branch.php";

final class BranchTest extends TestCase
{
    public function testGetBranchID()
    {
        $branch = new Branch();
        $branch->setBranchID(2);
        $branchID = $branch->getBranchID();

        $this->assertIsObject($branch);
        $this->assertIsNumeric($branchID);
    }

    public function testGetBranchName(): void
    {
        $branch = new Branch();
        $branch->setBranchName("Hello");
        $branchName = $branch->getBranchName();

        $this->assertIsObject($branch);
        $this->assertIsString($branchName);
    }

    public function testGetBranchAddress()
    {
        $branch = new Branch();
        $branch->setBranchAddress("Hello Branch");
        $branchAddress = $branch->getBranchAddress();

        $this->assertIsObject($branch);
        $this->assertIsString($branchAddress);
    }
}
