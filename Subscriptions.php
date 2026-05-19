<?php
abstract class Subscription {
    public function __construct(
        public float $monthlyFee,
        public int $minPeriodMonths,
        public array $channels,
        public array $features
    ) {}

    public function getDetails(): string {
        return "<strong>" . static::class . "</strong>: {$this->monthlyFee} грн/міс, " .
            "мінімум {$this->minPeriodMonths} міс. (Канали: " . implode(', ', $this->channels) . ")";
    }
}

class DomesticSubscription extends Subscription {}
class EducationalSubscription extends Subscription {}
class PremiumSubscription extends Subscription {}