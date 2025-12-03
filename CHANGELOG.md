# Changelog

## v1.0.0-alpha - Initial Alpha Release

### Added
- Introduced `PasswordHasher` class with secure hashing utilities.
- Added support for **Argon2id** hashing algorithm.
- Default hashing options:
  - memory_cost: 65536
  - time_cost: 4
  - threads: 2
- Implemented `hash()` method for generating secure password hashes.
- Implemented `verify()` method for validating passwords.
- Implemented `needsRehash()` for detecting outdated hashes.
- Added secure `generate()` random password utility.
- Included basic test suite using PocketTesting.
- Verified hashing, verification, rehash detection, and password generator behavior.

### Notes
- This is an **alpha release** designed for testing and feedback.
