<?php
require_once 'Authenticator.php';

class PaymentService {
    public function makePayment(string $user, float $amount): void {
        $auth = Authenticator::getInstance();

        echo "<p style='color: #2980b9;'>[PaymentService]: Перевірка авторизації для платежу...</p>";
        echo $auth->logIn($user);
        echo "💸 Платіж на суму {$amount} грн для користувача {$user} оброблено.<br>";
    }
}