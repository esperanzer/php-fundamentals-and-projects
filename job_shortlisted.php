<?php
//  Challenge 1: Job Application Filter
// You're building a system to shortlist applicants.
// ✅ Shortlist if:
// The person has experience ($hasExperience)
// AND has a degree ($hasDegree)
// OR if they have more than 5 years of experience ($yearsExperience > 5)
// ❌ Otherwise, reject.
// 👉 Write the condition and echo: "Shortlisted" or "Rejected"
// solution-what the challange mean is :
// You have experience AND degree
// OR you have more than 5 years of experience (alone)"
// Degree is not required if years > 5.
$hasExperience = true;
$hasDegree = true;
$yearsExperience = 5;

if (($hasExperience && $hasDegree) || $yearsExperience > 5) {
    echo "shortlisted";
} else {
    echo "rejected";
}
