<?php

namespace PocketHashing;

class PasswordHasher  
{
    /**
     * Default algorithm to use for hashing
     */
    private const DEFAULT_ALGORITHM = PASSWORD_ARGON2ID;

    /**
     * Default options for hashing
     */
    private const DEFAULT_OPTIONS = [
        'memory_cost' => 65536,
        'time_cost' => 4,
        'threads' => 2
    ];

    /**
     * Hash a password
     */
    public static function hash(string $password, array $options = []): string
    {
        $options = array_merge(self::DEFAULT_OPTIONS, $options);
        return password_hash($password, self::DEFAULT_ALGORITHM, $options);
    }

    /**
     * Verify a password against a hash
     */
    public static function verify(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Check if a hash needs to be rehashed
     */
    public static function needsRehash(string $hash, array $options = []): bool
    {
        $options = array_merge(self::DEFAULT_OPTIONS, $options);
        return password_needs_rehash($hash, self::DEFAULT_ALGORITHM, $options);
    }

    /**
     * Generate a secure random password
     */
    public static function generate(int $length = 16): string
    {
        // Generate raw binary random data
        $randomBytes = random_bytes($length);
        
        // Convert to a string of printable characters
        $password = substr(
            base64_encode($randomBytes),
            0,
            $length
        );
        
        // Replace URL-safe characters with special chars
        return strtr($password, [
            '+' => '!',
            '/' => '@',
            '=' => '#'
        ]);
    }
}