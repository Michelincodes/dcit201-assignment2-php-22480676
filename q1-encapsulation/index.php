<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 1: Encapsulation

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";
echo "========================\n";

$record = new StudentRecord("22480676", "Michelle Mensah");

echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

// Adding valid scores

echo "ADDING SCORES\n";

var_dump($record->addScore("DCIT 201", 85.5));
var_dump($record->addScore("MATH 223", 78.0));
var_dump($record->addScore("STAT 211", 64.5));

// Testing invalid scores

echo "\nTESTING INVALID INPUTS\n";

echo "Score above 100: ";
var_dump($record->addScore("ECON 101", 105));

echo "Duplicate course: ";
var_dump($record->addScore("DCIT 201", 90));

echo "Bad course code: ";
var_dump($record->addScore("dcit201", 80));

// Displaying academic results

echo "\nACADEMIC RESULTS\n";

echo "Course count: " . $record->getCourseCount() . "\n";

echo "Average: " . $record->getAverage() . "\n";

echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . "\n";

echo "MATH 223 Grade: " . $record->getGrade("MATH 223") . "\n";

echo "STAT 211 Grade: " . $record->getGrade("STAT 211") . "\n";

echo "Missing course Grade: " . $record->getGrade("COMP 101") . "\n";

// Testing empty name

echo "\nTESTING EMPTY NAME\n";

try {
    $badRecord = new StudentRecord("22480677", "   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Testing private scores

echo "\nTESTING PRIVATE SCORES\n";

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Error: Scores cannot be accessed externally.\n";
}

// Testing readonly student ID

echo "\nTESTING READONLY STUDENT ID\n";

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Student ID cannot be changed.\n";
}

// Testing invalid student ID

echo "\nTESTING INVALID STUDENT ID\n";

try {
    $invalidRecord = new StudentRecord("12345", "John Mensah");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}