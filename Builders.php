<?php
require_once 'Products.php';
interface Builder {
    public function reset(): void;
    public function setType(string $type): void;
    public function setSeats(int $seats): void;
    public function setEngine(string $engine): void;
    public function setTripComputer(bool $hasTripComputer): void;
    public function setGPS(bool $hasGPS): void;
}
class CarBuilder implements Builder {
    private Car $car;

    public function __construct() {
        $this->reset();
    }

    public function reset(): void {
        $this->car = new Car();
    }

    public function setType(string $type): void { $this->car->type = $type; }
    public function setSeats(int $seats): void { $this->car->seats = $seats; }
    public function setEngine(string $engine): void { $this->car->engine = $engine; }
    public function setTripComputer(bool $hasTripComputer): void { $this->car->hasTripComputer = $hasTripComputer; }
    public function setGPS(bool $hasGPS): void { $this->car->hasGPS = $hasGPS; }
    public function getResult(): Car {
        $product = $this->car;
        $this->reset();
        return $product;
    }
}
class CarManualBuilder implements Builder {
    private Manual $manual;

    public function __construct() {
        $this->reset();
    }

    public function reset(): void {
        $this->manual = new Manual();
    }

    public function setType(string $type): void {
        $this->manual->type = $type . " Manual";
        $this->manual->content .= "Посібник користувача для моделі: {$type}.\n";
    }

    public function setSeats(int $seats): void {
        $this->manual->content .= "Інструкція з безпеки: Даний автомобіль розрахований на {$seats} місць. Пристебніть ремені.\n";
    }

    public function setEngine(string $engine): void {
        $this->manual->content .= "Технічне обслуговування двигуна: Конфігурація двигуна — {$engine}. Перевіряйте рівень мастила кожні 10 000 км.\n";
    }

    public function setTripComputer(bool $hasTripComputer): void {
        if ($hasTripComputer) {
            $this->manual->content .= "Бортовий комп'ютер: Для активації головного меню натисніть кнопку 'Menu' на кермі.\n";
        }
    }

    public function setGPS(bool $hasGPS): void {
        if ($hasGPS) {
            $this->manual->content .= "Навігація: Перед початком руху оновіть карти через Wi-Fi.\n";
        }
    }

    public function getResult(): Manual {
        $product = $this->manual;
        $this->reset();
        return $product;
    }
}