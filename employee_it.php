<?php
//Given a list of employees with their name, department, and age — print only those
//from the ‘IT’ department who are adults (18+),and say whether their age is even or odd.”

 //1. Define the data
$employees = [
    ["name" => "margret", "department" =>"IT", "age"=> 30],
    ["name"=> "rose", "department"=>"IT", "age"=>27],
    ["name" => "ethel", "department" =>"legal", "age"=>17]
];
//2.loop through the array
foreach($employees as $employee)
{
    //condition check
 if($employee["department"] =="IT" && $employee["age"] >=18)
 {
     if($employee["age"] %2==0)
     
     {
        echo $employee["name"]." is from IT, is an adult and their age is even \n";
    }else{
        echo $employee["name"]."  is from IT, is an adult with an odd age \n";
     }

 }

};