<?php
class Rectangle {
    public $width;
    public $height;

    // Constructor with default values
    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    // Method to calculate area
    public function getArea() {
        return $this->width * $this->height;
    }

    // Method to calculate perimeter
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
}

// Example usage
$rect1 = new Rectangle(); 
echo "Rectangle 1 - Area: " . $rect1->getArea() . "<br>";
echo "Rectangle 1 - Perimeter: " . $rect1->getPerimeter() . "<br>";

$rect2 = new Rectangle(5, 10);
echo "Rectangle 2 - Area: " . $rect2->getArea() . "<br>";
echo "Rectangle 2 - Perimeter: " . $rect2->getPerimeter() . "<br>";
?>
