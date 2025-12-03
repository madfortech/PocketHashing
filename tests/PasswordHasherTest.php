<?php

namespace PocketHashing\Tests;

require __DIR__ . '/../vendor/autoload.php';

use PocketHashing\PasswordHasher;
use PocketTesting\Testing;

class PasswordHasherTest extends Testing
{
    public function run()
    {
        $password = "MySecret123";

        // STEP 1: Hash generation test
        $hash = PasswordHasher::hash($password);

        $this->checkTrue(!empty($hash), "Hash should not be empty");
        $this->checkTrue(password_verify($password, $hash), "Hash should match original password");

        // STEP 2: Verify function test
        $verify = PasswordHasher::verify($password, $hash);
        $this->checkTrue($verify, "verify() should return true");

        // STEP 3: Rehash test
        $needsRehash = PasswordHasher::needsRehash($hash);
        $this->checkFalse($needsRehash, "Hash should not need rehash with same options");

        // STEP 4: Password generator
        $generated = PasswordHasher::generate(16);

        $this->checkEqual(16, strlen($generated), "Generated password length should be 16");
        $this->checkFalse(strpos($generated, '=') !== false, "Generated password should not contain '='");
        $this->checkTrue(is_string($generated), "Generated password should be a string");

        // Summary
        $this->summary();
    }
}

$test = new PasswordHasherTest();
$test->run();
