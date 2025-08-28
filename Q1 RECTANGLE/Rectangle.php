<?php
class Rectangle {
    private float $width;
    private float $height;

    // Constructor with default values
    public function __construct(float $width = 1.0, float $height = 1.0) {
        $this->width = $width;
        $this->height = $height;
    }

    // Method to calculate area
    public function getArea(): float {
        return $this->width * $this->height;
    }

    // Method to calculate perimeter
    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }

    // Optional: Getters for width and height
    public function getWidth(): float {
        return $this->width;
    }

    public function getHeight(): float {
        return $this->height;
    }
}
?>