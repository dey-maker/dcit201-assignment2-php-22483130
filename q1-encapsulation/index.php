<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 1

require_once 'StudentRecord.php';

echo "=== Question 1: Student Academic Record ===\n\n";


$student = new StudentRecord("22483130", "  Kwame Mensah  ");
echo "Student: " . $student->getName() . " (ID: " . $student->studentId . ")\n\n";


echo "Adding DCIT 201 (84.5): " . ($student->addScore("DCIT 201", 84.5) ? "Added" : "Rejected") . "\n";
echo "Adding DCIT 203 (72.0): " . ($student->addScore("DCIT 203", 72.0) ? "Added" : "Rejected") . "\n";
echo "Adding MATH 223 (61.5): " . ($student->addScore("MATH 223", 61.5) ? "Added" : "Rejected") . "\n\n";


echo "Adding score > 100 (DCIT 205, 105): " . ($student->addScore("DCIT 205", 105) ? "Added" : "Rejected") . "\n";
echo "Adding duplicate course (DCIT 201, 90): " . ($student->addScore("DCIT 201", 90) ? "Added" : "Rejected") . "\n";
echo "Adding badly formatted code (dcit201, 80): " . ($student->addScore("dcit201", 80) ? "Added" : "Rejected") . "\n\n";


echo "Courses Recorded: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";
echo "Grade for DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "Grade for STAT 201 (unregistered): " . $student->getGrade("STAT 201") . "\n\n";


try {
    $student->setName("   ");
} catch (Throwable $e) {
    echo "Empty name caught: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores['DCIT 201'];
} catch (Throwable $e) {
    echo "Private \$scores access caught: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "11112222";
} catch (Throwable $e) {
    echo "Readonly \$studentId modification caught: " . $e->getMessage() . "\n";
}
