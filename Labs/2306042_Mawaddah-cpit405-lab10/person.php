<?php
// Student ID: 2306042
// Name: Mawaddah Asiri
// CPIT-405 Lab 10 - Task 2: translate the class diagram into code
//
//   Person                      Professor  ──extends──▷  Person
//   - name: String              - salary: Float
//   + speak()                   + Teach()
//   + getName(): String

class Person {
    private string $name;   // "-" in the diagram = private

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function speak(): string {
        return "Hello, my name is {$this->name}.";
    }

    public function getName(): string {
        return $this->name;
    }
}

// The hollow arrow means inheritance: Professor is a Person
class Professor extends Person {
    private float $salary;

    public function __construct(string $name, float $salary) {
        parent::__construct($name);   // set the inherited name
        $this->salary = $salary;
    }

    public function Teach(): string {
        // name is private in Person, so we use the public getName()
        return $this->getName() . " is teaching CPIT-405.";
    }
}

// Demo
$nl = (PHP_SAPI === 'cli') ? "\n" : "<br>\n";

$person = new Person("Sara");
echo $person->speak() . $nl;
echo "getName(): " . $person->getName() . $nl;

$prof = new Professor("Dr. Ahmed", 15000.50);
echo $prof->speak() . $nl;            // inherited from Person
echo $prof->Teach() . $nl;
echo "Is Professor a Person? " . ($prof instanceof Person ? "Yes" : "No") . $nl;
