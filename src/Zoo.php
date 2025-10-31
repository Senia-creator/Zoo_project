<?php

namespace ZooProject;

use ZooProject\Animals\Animal;

class Zoo
{
    private array $animals = [];

    public function addAnimal(Animal $animal): void
    {
        $this->animals[] = $animal;
        echo "Добавлено животное: " . $animal->getInfo() . "\n";
    }

    public function listAnimals(): void
    {
        if (empty($this->animals)) {
            echo "В зоопарке пока нет животных.\n";
            return;
        }

        echo "    ЖИВОТНЫЕ В ЗООПАРКЕ    \n";
        foreach ($this->animals as $index => $animal) {
            echo ($index + 1) . ". " . $animal->getInfo() . "\n";
        }
        echo "                       \n";
    }

    public function animalSounds(): void
    {
        if (empty($this->animals)) {
            echo "В зоопарке пока нет животных.\n";
            return;
        }

        echo "    ЗВУКИ ЖИВОТНЫХ    \n";
        foreach ($this->animals as $animal) {
            echo $animal->getName() . " издает звук: " . $animal->makeSound() . "\n";
        }
        echo "                 \n";
    }

    public function getAnimalCount(): int
    {
        return count($this->animals);
    }
}