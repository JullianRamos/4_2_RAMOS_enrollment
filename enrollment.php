<?php

class Student {
    private $name;
    private $courses = [];
    private $courseCost = 1450; // Cost per course

    // Constructor to set the student's name
    public function __construct($name) {
        $this->name = $name;
    }

    // Method to enroll in a course
    public function enrollCourse($courseName) {
        $this->courses[] = $courseName;
        echo "{$this->name} has enrolled in {$courseName}.\n";
    }

    // Method to delete a course
    public function deleteCourse($courseName) {
        $index = array_search($courseName, $this->courses);
        if ($index !== false) {
            unset($this->courses[$index]);
            echo "{$courseName} has been removed from {$this->name}'s courses.\n";
        } else {
            echo "Course not found.\n";
        }
    }

    // Method to calculate total enrollment fee
    public function totalEnrollmentFee() {
        return count($this->courses) * $this->courseCost;
    }

    // Method to display enrolled courses
    public function displayCourses() {
        if (empty($this->courses)) {
            echo "{$this->name} is not enrolled in any courses.\n";
        } else {
            echo "{$this->name} is enrolled in the following courses:\n";
            foreach ($this->courses as $course) {
                echo "- {$course}\n";
            }
        }
    }
}
