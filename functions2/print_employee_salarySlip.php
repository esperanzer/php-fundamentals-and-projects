<?php
// Employee Details
$employeeName = "John Banda";
$hoursWorked = 40;
$hourlyRate = 15;
$overtimeHours = 7.5;

// Step 1: Basic Salary
$basicSalary = $hoursWorked * $hourlyRate;

// Step 2: Overtime Pay
$overtimeRate = $hourlyRate * 1.5;
$overtimePay = $overtimeHours * $overtimeRate;

// Step 3: Gross Pay
$allowances = 70;
$bonuses = 45;
$grossPay = $basicSalary + $overtimePay + $allowances + $bonuses;

// Step 4: Deductions
$zra = 30;
$napsa = 10;
$nhima = 47;
$totalDeductions = $zra + $napsa + $nhima;

// Step 5: Net Pay
$netPay = $grossPay - $totalDeductions;
?>

<!DOCTYPE html>
<html>

<head>
    <title>Employee Payslip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .slip {
            max-width: 500px;
            border: 2px solid #333;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        td,
        th {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .total {
            font-weight: bold;
        }

        .net {
            font-size: 18px;
            font-weight: bold;
            color: green;
            text-align: center;
            padding: 10px;
        }

        .print-btn {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        button {
            padding: 10px 20px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: darkblue;
        }
    </style>
</head>

<body>
    <div class="slip">
        <h2>Employee Salary Slip</h2>
        <p><strong>Employee Name:</strong> <?= $employeeName ?></p>

        <table>
            <tr>
                <td>Hours Worked</td>
                <td><?= $hoursWorked ?></td>
            </tr>
            <tr>
                <td>Hourly Rate</td>
                <td><?= $hourlyRate ?></td>
            </tr>
            <tr>
                <td>Basic Salary</td>
                <td><?= $basicSalary ?></td>
            </tr>
            <tr>
                <td>Overtime Hours</td>
                <td><?= $overtimeHours ?></td>
            </tr>
            <tr>
                <td>Overtime Rate</td>
                <td><?= $overtimeRate ?></td>
            </tr>
            <tr>
                <td>Overtime Pay</td>
                <td><?= $overtimePay ?></td>
            </tr>
            <tr>
                <td>Allowances</td>
                <td><?= $allowances ?></td>
            </tr>
            <tr>
                <td>Bonuses</td>
                <td><?= $bonuses ?></td>
            </tr>
            <tr class="total">
                <td>Gross Pay</td>
                <td><?= $grossPay ?></td>
            </tr>
            <tr>
                <td>ZRA</td>
                <td><?= $zra ?></td>
            </tr>
            <tr>
                <td>NAPSA</td>
                <td><?= $napsa ?></td>
            </tr>
            <tr>
                <td>NHIMA</td>
                <td><?= $nhima ?></td>
            </tr>
            <tr class="total">
                <td>Total Deductions</td>
                <td><?= $totalDeductions ?></td>
            </tr>
        </table>

        <div class="net">Net Pay: <?= $netPay ?></div>

        <div class="print-btn">
            <button onclick="window.print()">Print Payslip</button>
        </div>
    </div>
</body>

</html>