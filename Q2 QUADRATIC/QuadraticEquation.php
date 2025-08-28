<?php
class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA() { return $this->a; }
    public function getB() { return $this->b; }
    public function getC() { return $this->c; }

    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    public function getRoot1() {
        $disc = $this->getDiscriminant();
        if ($disc < 0 || $this->a == 0) {
            return null;
        }
        return (-$this->b + sqrt($disc)) / (2 * $this->a);
    }

    public function getRoot2() {
        $disc = $this->getDiscriminant();
        if ($disc < 0 || $this->a == 0) {
            return null;
        }
        return (-$this->b - sqrt($disc)) / (2 * $this->a);
    }
}
?>
