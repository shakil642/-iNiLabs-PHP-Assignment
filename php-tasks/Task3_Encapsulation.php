<?php

class Employee
{
    private string $name;
    private float $salary;

    public function __construct(string $name, float $salary)
    {
        $this->name = $name;
        $this->setSalary($salary);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function setSalary(float $newSalary): void
    {
        if ($newSalary < 0) {
            throw new InvalidArgumentException("Salary cannot be negative.");
        }
        $this->salary = $newSalary;
    }
}

// Example Usage
try {
    $emp = new Employee("John Doe", 50000);
    echo "Employee: " . $emp->getName() . "\n";
    echo "Salary: " . $emp->getSalary() . "\n";

    echo "Updating salary to 60000...\n";
    $emp->setSalary(60000);
    echo "New Salary: " . $emp->getSalary() . "\n";

    echo "Attempting to set negative salary...\n";
    $emp->setSalary(-100);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
