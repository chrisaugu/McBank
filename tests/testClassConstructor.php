<?php

public function testClassConstructor()
{
    $user = new Account(18, 'John');

    $this->assertSame('John', $user->getAccountName());
    $this->assertSame(18, $user->age);
    $this->assertEmpty($user->favorite_movies);
}