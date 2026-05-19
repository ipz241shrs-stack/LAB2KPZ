<?php
require_once 'Director.php';
require_once 'Builders.php';

echo "<div style='font-family: sans-serif; background: #fafafa; padding: 20px; border-radius: 8px; max-width: 800px; margin: 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px;'>Тестування патерну Builder (Будівельник)</h2>";

$director = new Director();

echo "<h3 style='color: #d35400;'>[Етап 1] Виробництво Спорткара</h3>";

$carBuilder = new CarBuilder();
$director->constructSportsCar($carBuilder);
$sportsCar = $carBuilder->getResult();

$manualBuilder = new CarManualBuilder();
$director->constructSportsCar($manualBuilder);
$sportsManual = $manualBuilder->getResult();
echo "<div style='background: #fff; border-left: 4px solid #e74c3c; padding: 10px; margin-bottom: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);'>";
echo $sportsCar->showSpecification();
echo "</div>";

echo "<div style='background: #fff; border-left: 4px solid #7f8c8d; padding: 10px; font-size: 0.95em; color: #555; box-shadow: 0 1px 3px rgba(0,0,0,0.05);'>";
echo $sportsManual->showManual();
echo "</div>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";
echo "<h3 style='color: #2980b9;'>[Етап 2] Виробництво Міського авто</h3>";
$director->constructCityCar($carBuilder);
$cityCar = $carBuilder->getResult();
$director->constructCityCar($manualBuilder);
$cityManual = $manualBuilder->getResult();
echo "<div style='background: #fff; border-left: 4px solid #3498db; padding: 10px; margin-bottom: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);'>";
echo $cityCar->showSpecification();
echo "</div>";

echo "<div style='background: #fff; border-left: 4px solid #7f8c8d; padding: 10px; font-size: 0.95em; color: #555; box-shadow: 0 1px 3px rgba(0,0,0,0.05);'>";
echo $cityManual->showManual();
echo "</div>";

echo "</div>";