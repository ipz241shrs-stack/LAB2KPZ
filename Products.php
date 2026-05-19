<?php

class Car {
    public string $type = '';
    public int $seats = 0;
    public string $engine = '';
    public bool $hasTripComputer = false;
    public bool $hasGPS = false;

    public function showSpecification(): string {
        return "🚗 <strong>Автомобіль [{$this->type}]</strong>:<br>" .
            "- Кількість місць: {$this->seats}<br>" .
            "- Двигун: {$this->engine}<br>" .
            "- Бортовий комп'ютер: " . ($this->hasTripComputer ? "Є" : "Немає") . "<br>" .
            "- Навігація GPS: " . ($this->hasGPS ? "Є" : "Немає") . "<br>";
    }
}

class Manual {
    public string $type = '';
    public string $content = '';

    public function showManual(): string {
        return "📖 <strong>Інструкція для [{$this->type}]</strong>:<br>" .
            nl2br($this->content);
    }
}