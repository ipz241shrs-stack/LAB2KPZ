<?php
require_once 'User.php';
require_once 'SubscriptionProviders.php';

class OrderProcessingSystem {
    private array $history = [];

    public function checkout(User $user, SubscriptionProvider $provider, string $subType): void {
        try {
            $subscription = $provider->processOrder($subType);
            $this->history[] = [
                'user' => $user->name,
                'source' => get_class($provider),
                'details' => $subscription->getDetails()
            ];
        } catch (Exception $e) {
            $this->history[] = [
                'user' => $user->name,
                'source' => get_class($provider),
                'error' => $e->getMessage()
            ];
        }
    }

    public function showLog(): void {
        echo "<div style='font-family: sans-serif; background: #fafafa; padding: 20px; border-radius: 8px; max-width: 700px; margin: 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
        echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px;'>Лог транзакцій системи:</h2>";
        foreach ($this->history as $log) {
            echo "<p style='margin: 10px 0;'>👤 <strong>{$log['user']}</strong> через <span style='color: #2980b9;'>{$log['source']}</span>:<br>";
            echo isset($log['error']) ? "<span style='color:#e74c3c;'>❌ Помилка: {$log['error']}</span>" : "✅ {$log['details']}";
            echo "</p><hr style='border: 0; border-top: 1px solid #eee;'>";
        }
        echo "</div>";
    }
}