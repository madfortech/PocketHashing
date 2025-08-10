<?php

namespace PocketHashing\Test;

use PHPUnit\Framework\TestCase;
use PocketHashing\PasswordHasher;

class PasswordHasherTest extends TestCase
{
    private string $testPassword = 'MySecurePassword123!';
    private string $testHash;

    protected function setUp(): void
    {
        parent::setUp();
        $this->testHash = PasswordHasher::hash($this->testPassword);
    }

    public function testHashCreatesValidHash()
    {
        $this->assertNotEmpty($this->testHash);
        $this->assertStringStartsWith('$argon2id$', $this->testHash);
    }

    public function testVerifyCorrectPassword()
    {
        $this->assertTrue(PasswordHasher::verify($this->testPassword, $this->testHash));
    }

    public function testVerifyIncorrectPassword()
    {
        $this->assertFalse(PasswordHasher::verify('wrongpassword', $this->testHash));
    }

    public function testNeedsRehashWithSameOptions()
    {
        $this->assertFalse(PasswordHasher::needsRehash($this->testHash));
    }

    public function testNeedsRehashWithDifferentOptions()
    {
        $options = ['time_cost' => 5]; // Different from default
        $this->assertTrue(PasswordHasher::needsRehash($this->testHash, $options));
    }

    public function testGeneratePassword()
    {
        $password1 = PasswordHasher::generate(12);
        $password2 = PasswordHasher::generate(12);

        $this->assertEquals(12, strlen($password1));
        $this->assertNotEquals($password1, $password2);
        
        // Test with different lengths
        $this->assertEquals(16, strlen(PasswordHasher::generate()));
        $this->assertEquals(24, strlen(PasswordHasher::generate(24)));
    }

    public function testGeneratePasswordContainsSpecialChars()
    {
        $password = PasswordHasher::generate(32);
        $this->assertMatchesRegularExpression('/[!@#]/', $password);
    }
}
