<?php

abstract class Animal
{
    abstract public function makeSound(): string;
}

class Dog extends Animal
{
    public function makeSound(): string
    {
        return "Woof! Woof!";
    }
}

class Cat extends Animal
{
    public function makeSound(): string
    {
        return "Meow!";
    }
}

class Cow extends Animal
{
    public function makeSound(): string
    {
        return "Moo!";
    }
}

// Example Usage
$animals = [
    new Dog(),
    new Cat(),
    new Cow()
];

foreach ($animals as $animal) {
    echo get_class($animal) . " says: " . $animal->makeSound() . "\n";
}
