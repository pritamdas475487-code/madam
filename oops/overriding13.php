<?php
class Animal {
    public function makeSound() {
        echo "Some generic animal sound\n";
    }
}

class Dog extends Animal {
    public function makeSound() {
        echo "Woof!\n";
    }
}

// Usage
// $animal = new Animal();
$dog = new Dog();

// $animal->makeSound(); // Outputs: Some generic animal sound
$dog->makeSound();   // Outputs: Woof!
$dog->makeSound();
?>