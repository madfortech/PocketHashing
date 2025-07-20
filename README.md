# PocketHashing
Package design especially for pocketphp boilerplate

### Installation

You can install the package via composer:

```bash
composer require pocketphp/pockethashing
```

### Usage

1- How to hash a password add this code in your file User.php

```php
use PocketHashing\PasswordHasher;   

// Add this create function in your User.php file
    public function create($name, $email, $password) {
        $hashedPassword = PasswordHasher::hash($password);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $email, $hashedPassword]);
    }

    same as update function
    public function update($id, $name, $email, $password) {
        $hashedPassword = PasswordHasher::hash($password);
        $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
        return $stmt->execute([$name, $email, $hashedPassword, $id]);
    }
```
2- How to verify a password add this code in your file User.php

``` php

    // Verify password
    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        $isValid = PasswordHasher::verify($password, $user->password);
        
        // Check if password needs rehashing (for upgraded security)
        if ($isValid && PasswordHasher::needsRehash($user->password)) {
            $this->update($user->id, $user->name, $user->email, $password);
        }
        
        return $isValid;
    }
```
 

### License

MIT


