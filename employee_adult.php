<?php
//“Given a list of employees and their ages, print only those who are adults (18 or older),
//and say whether their age is even or odd.

//1. Define the data
$employees = [
    ["name"=> "esperanza", "age"=>30],
    ["name"=> "lily", "age"=>15],
    ["name"=> "moze", "age"=>33],

];
//2. Loop through the array
foreach($employees as $employee){
                                        //3. Apply a condition inside the loop: only if age ≥ 18
    if($employee["age"] >=18)
    {                                        // 4. Inside that block, check if the age is even or odd
        if($employee["age"] %2==0)
        {
            echo $employee["name"] . " is an adult and their age is even \n";

        }else{
            echo  $employee["name"] . " is an adult and their age is odd \n";
        }
    }
}

