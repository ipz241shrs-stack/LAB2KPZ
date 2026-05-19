<?php
require_once 'Factories.php';
require_once 'Client.php';
echo "<h2 style='text-align: center; font-family: sans-serif; color: #333;'>Демонстрація роботи патерну Abstract Factory</h2>";

$store = new TechStore();
$store->renderShowcase(new IProneFactory(), "IProne");
$store->renderShowcase(new KiaomiFactory(), "Kiaomi");
$store->renderShowcase(new BalaxyFactory(), "Balaxy");