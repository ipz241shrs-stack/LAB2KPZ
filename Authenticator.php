<?php

final class Authenticator {
    private static ?Authenticator $instance = null;
    private array $loggedUsers = [];
    private function __construct() {}
    private function __clone() {}
    public function __wakeup() {
        throw new \Exception("Не можна десеріалізувати Одинака (Singleton).");
    }
    public static function getInstance(): Authenticator {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function logIn(string $username): string {
        $this->loggedUsers[] = $username;
        return "🔐 Користувач <strong>{$username}</strong> успішно пройшов автентифікацію.<br>";
    }

    public function getActiveSessions(): string {
        return "Активні сесії в системі: [" . implode(', ', $this->loggedUsers) . "]<br>";
    }
}