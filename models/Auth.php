<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';

final class Auth
{
    public function register(string $username, string $email, string $password): int
    {
        $pdo = Database::connection();
        $check = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
        $check->execute(['username' => $username, 'email' => $email]);
        if ($check->fetch()) {
            throw new DomainException('Ce nom d’utilisateur ou cette adresse courriel est déjà utilisé.');
        }
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :hash)');
        $stmt->execute([
            'username' => $username,
            'email' => mb_strtolower($email),
            'hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public function authenticate(string $identity, string $password): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, username, email, password_hash, role FROM users WHERE email = :email OR username = :username LIMIT 1'
        );
        $stmt->execute(['email' => mb_strtolower($identity), 'username' => $identity]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        unset($user['password_hash']);
        return $user;
    }
}
