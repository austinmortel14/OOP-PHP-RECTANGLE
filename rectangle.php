<?php

class Rectangle {
    // Private data fields
    private $width;
    private $height;
    
    /**
     * Constructor that creates a rectangle with specified width and height
     * Default values are 1 for both width and height
     * 
     * @param double $width The width of the rectangle (default: 1)
     * @param double $height The height of the rectangle (default: 1)
     */
    public function __construct($width = 1.0, $height = 1.0) {
        $this->setWidth($width);
        $this->setHeight($height);
    }
    
    /**
     * Set the width of the rectangle with validation
     * 
     * @param double $width The width value
     * @throws InvalidArgumentException if width is not positive
     */
    public function setWidth($width) {
        if (!is_numeric($width) || $width <= 0) {
            throw new InvalidArgumentException("Width must be a positive number");
        }
        $this->width = (double)$width;
    }
    
    /**
     * Set the height of the rectangle with validation
     * 
     * @param double $height The height value
     * @throws InvalidArgumentException if height is not positive
     */
    public function setHeight($height) {
        if (!is_numeric($height) || $height <= 0) {
            throw new InvalidArgumentException("Height must be a positive number");
        }
        $this->height = (double)$height;
    }
    
    /**
     * Get the width of the rectangle
     * 
     * @return double The width value
     */
    public function getWidth() {
        return $this->width;
    }
    
    /**
     * Get the height of the rectangle
     * 
     * @return double The height value
     */
    public function getHeight() {
        return $this->height;
    }
    
    /**
     * Calculate and return the area of the rectangle
     * Formula: area = width * height
     * 
     * @return double The area of the rectangle
     */
    public function getArea() {
        return $this->width * $this->height;
    }
    
    /**
     * Calculate and return the perimeter of the rectangle
     * Formula: perimeter = 2 * (width + height)
     * 
     * @return double The perimeter of the rectangle
     */
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
    
    /**
     * String representation of the rectangle object
     * 
     * @return string String containing rectangle details
     */
    public function __toString() {
        return sprintf("Rectangle [Width: %.2f, Height: %.2f, Area: %.2f, Perimeter: %.2f]",
            $this->width, $this->height, $this->getArea(), $this->getPerimeter());
    }
}

// Example usage and demonstration
try {
    echo "=== Rectangle Class Demonstration ===\n\n";
    
    // Create rectangle with default values (1x1)
    $rect1 = new Rectangle();
    echo "Rectangle 1 (default): " . $rect1 . "\n";
    
    // Create rectangle with custom values
    $rect2 = new Rectangle(5.0, 3.0);
    echo "Rectangle 2 (5x3): " . $rect2 . "\n";
    
    // Create another rectangle
    $rect3 = new Rectangle(7.5, 4.2);
    echo "Rectangle 3 (7.5x4.2): " . $rect3 . "\n";
    
    // Demonstrate individual method calls
    echo "\n=== Individual Method Calls ===\n";
    echo "Rectangle 2 - Width: " . $rect2->getWidth() . "\n";
    echo "Rectangle 2 - Height: " . $rect2->getHeight() . "\n";
    echo "Rectangle 2 - Area: " . $rect2->getArea() . "\n";
    echo "Rectangle 2 - Perimeter: " . $rect2->getPerimeter() . "\n";
    
    // Demonstrate modifying values
    echo "\n=== Modifying Values ===\n";
    $rect2->setWidth(8.0);
    $rect2->setHeight(6.0);
    echo "Rectangle 2 (modified to 8x6): " . $rect2 . "\n";
    
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example with error handling
echo "\n=== Error Handling Example ===\n";
try {
    $invalidRect = new Rectangle(-5, 10);
} catch (InvalidArgumentException $e) {
    echo "Caught exception: " . $e->getMessage() . "\n";
}

?>