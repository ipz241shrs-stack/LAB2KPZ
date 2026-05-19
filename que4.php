<?php
require_once 'Virus.php';
require_once 'VirusEvolution.php';

echo "<div style='font-family: sans-serif; background: #fafafa; padding: 20px; border-radius: 8px; max-width: 800px; margin: 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #9b59b6; padding-bottom: 10px;'>Тестування патерну Prototype (Глибоке клонування)</h2>";

$grandpaVirus = new Virus(1.2, 24, "Альфа-0", "Грип");

$parentVirus1 = new Virus(1.5, 12, "Бета-1", "Грип");
$parentVirus2 = new Virus(1.4, 10, "Бета-2", "Грип");
$grandpaVirus->addChild($parentVirus1);
$grandpaVirus->addChild($parentVirus2);

$childVirus1 = new Virus(1.8, 2, "Гамма-1.1", "Грип");
$parentVirus1->addChild($childVirus1);

echo "<h3>🌳 Оригінальне дерево вірусів:</h3>";
echo "<div style='background: #edf2f7; padding: 10px; border-radius: 4px;'>" . $grandpaVirus->getTreeHtml() . "</div>";

$evolution = new VirusEvolution();
$clonedGrandpa = $evolution->createMutatedClone($grandpaVirus, "(Мутант-X)");

echo "<h3>🧬 Клоноване та мутоване дерево вірусів:</h3>";
echo "<div style='background: #fef3c7; padding: 10px; border-radius: 4px;'>" . $clonedGrandpa->getTreeHtml() . "</div>";
echo "<h3>🔍 Перевірка автономності клонів:</h3>";
$childVirus1->name = "Гамма-1.1 [Змінено в оригіналі]";

echo "<p>Якщо глибоке копіювання спрацювало правильно, зміна імені онука в оригіналі <strong>не повинна</strong> вплинути на онука в клонованому дереві.</p>";

echo "<strong>Онук в оригіналі тепер:</strong> " . $grandpaVirus->children[0]->children[0]->name . "<br>";
echo "<strong>Онук у клоні залишився:</strong> " . $clonedGrandpa->children[0]->children[0]->name . "<br><br>";

if ($grandpaVirus->children[0]->children[0]->name !== $clonedGrandpa->children[0]->children[0]->name) {
    echo "<span style='color: #27ae60; font-weight: bold;'>✔ Тест пройдено! Всі вкладені об'єкти (діти) клонувалися автономно (Deep Copy працює).</span>";
} else {
    echo "<span style='color: #e74c3c; font-weight: bold;'>❌ Помилка! Зміни синхронізувалися, копіювання залишилось поверхневим.</span>";
}

echo "</div>";