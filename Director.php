<?php
require_once 'Builders.php';

class Director {
    public function constructSportsCar(Builder $builder): void {
        $builder->reset();
        $builder->setType("Спорткар");
        $builder->setSeats(2);
        $builder->setEngine("V8 подвійний турбонаддув (4.0л)");
        $builder->setTripComputer(true);
        $builder->setGPS(true);
    }
    public function constructCityCar(Builder $builder): void {
        $builder->reset();
        $builder->setType("Міський хетчбек");
        $builder->setSeats(5);
        $builder->setEngine("1.5л Еко-Буст (Гібрид)");
        $builder->setTripComputer(true);
        $builder->setGPS(false);
    }
}