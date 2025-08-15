<?php

//You are given a list of students and their scores. Write a PHP script that:
// Loops through each student.
// Prints:
// The student's name,
// Their score,
// And a message based on the score:
// "Excellent" if score is 80 or above,
// "Good" if score is between 60 and 79,
// "Needs Improvement" if score is below 60.

$students = [

  ["name" => "Isaac", "score" => '40'],
  ["name" => "Margret", "score" => '70'],
  ["name" => "Scott", "score" => '90'],
];

foreach ($students as $student) {
  if ($student["score"] >= 80) {
    echo $student["name"] . " scored " .  $student["score"] . " : Execellent \n";
  }
  if ($student["score"] >= 60 && $student["score"] <= 79) {
    echo  $student["name"] . " scored "  . $student["score"] . " : Good \n";
  }
  if ($student["score"] < 60) {
    echo  $student["name"] . " scored " . $student["score"] . " : Needs Improvements  \n";
  }
}
