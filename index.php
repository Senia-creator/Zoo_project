<?php

require_once __DIR__ . '/vendor/autoload.php';

use ZooProject\Zoo;
use ZooProject\Animals\Dog;
use ZooProject\Animals\Cat;

$zoo = new Zoo();

echo "    СОЗДАНИЕ ЗООПАРКА     \n";

$dog1 = new Dog("Бобик", 3, "Лабрадор");
$dog2 = new Dog("Рекс", 5, "Овчарка");
$cat1 = new Cat("Мурка", 2, "рыжий");
$cat2 = new Cat("Васька", 4, "черный");

echo "\n";

$zoo->addAnimal($dog1);
$zoo->addAnimal($dog2);
$zoo->addAnimal($cat1);
$zoo->addAnimal($cat2);

echo "\n";

$zoo->listAnimals();

echo "\n";

$zoo->animalSounds();

echo "\n";

echo "Всего животных в зоопарке: " . $zoo->getAnimalCount() . "\n";