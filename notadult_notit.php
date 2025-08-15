<?php
//Underage and not in IT: put them in bracket
//-ethel (Legal, 17)
//- sasha (sales, 15)
//Total: 2

//print employees under 18 and not in IT
$employees = [
    ["name" => "margret", "department" => "IT", "age" => 30],
    ["name" => "rose", "department" => "IT", "age" => 27],
    ["name" => "ethel", "department" => "Legal", "age" => 17],
    ["name" => "liam", "department" => "HR", "age" => 35],
    ["name" => "sasha", "department" => "sales", "age" => 15],
];
$count=0;
foreach($employees as $employee)
{
    if($employee["age"] <18 && $employee["department"] !=="IT")
    {
        echo "- " . $employee["name"] . " (" . $employee["department"] . ", " . $employee["age"] . ")\n";
        

        $count++;
    }
}
echo "Tolal: $count\n";
