<?php
//Count how many adults are in IT, adult is 18 and older

$employees = [
    ["name" => "margret", "department" => "IT", "age" => 30],
    ["name" => "rose", "department" => "IT", "age" => 27],
    ["name" => "ethel", "department" => "Legal", "age" => 17],
    ["name" => "liam", "department" => "HR", "age" => 35],
    ["name" => "sasha", "department" => "IT", "age" => 40],
];

$count = 0;

foreach($employees as $employee)
{
    if($employee["department"] =="IT" && $employee["age"] >=18)
    {
        echo $employee["name"] . " is from IT and is adult \n";
        $count++;
    }

}
echo "Total IT adults: $count\n";

