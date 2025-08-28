<?php

class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    public function addCourse($courseName) {
        if (!in_array($courseName, $this->courses)) {
            $this->courses[] = $courseName;
        }
    }

    public function deleteCourse($courseName) {
        $index = array_search($courseName, $this->courses);
        if ($index !== false) {
            unset($this->courses[$index]);
            $this->courses = array_values($this->courses); // reindex
        }
    }

    public function getCourses() {
        return $this->courses;
    }

    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }

    public function getName() {
        return $this->name;
    }
}

// Example usage:
$student = new Student("Juan Dela Cruz");
$student->addCourse("Mathematics");
$student->addCourse("Science");
$student->addCourse("English");
$student->deleteCourse("Science");

echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Enrolled Courses: " . implode(", ", $student->getCourses()) . PHP_EOL;
echo "Total Enrollment Fee: PHP " . $student->getTotalFee() . PHP_EOL;