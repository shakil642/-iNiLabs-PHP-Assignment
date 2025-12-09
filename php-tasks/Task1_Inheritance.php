<?php

abstract class Shape
{
    abstract public function calculateArea(): float;
}

class Circle extends Shape
{
    private float $radius;

    public function __construct(float $radius)
    {
        $this->radius = $radius;
    }

    public function calculateArea(): float
    {
        return pi() * pow($this->radius, 2);
    }
}

class Rectangle extends Shape
{
    private float $width;
    private float $height;

    public function __construct(float $width, float $height)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function calculateArea(): float
    {
        return $this->width * $this->height;
    }
}

// Example Usage
$circle = new Circle(5);
echo "Circle Area (Radius 5): " . $circle->calculateArea() . "\n";

$rectangle = new Rectangle(4, 6);
echo "Rectangle Area (4x6): " . $rectangle->calculateArea() . "\n";
