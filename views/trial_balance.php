<?php
include_once "templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

$database = new Database();
$connected_database = $database->connect_to_database();

$transaction = new Transaction($connected_database);

$income = $transaction->return_sum_of_income();
$expenses = $transaction->return_sum_of_expenses();
$net_income = $transaction->return_net_income();

$transferred_from_former_years = 1000;
$bank_account = $net_income + $transferred_from_former_years;
$total_assets = $bank_account;

$this_years_result = $net_income;
$total_liabilities = $this_years_result + $transferred_from_former_years;

($income??0);

echo "

<a href='frontpage.php' class='btn btn-primary btn-sm'> Frontpage </a>

<br><br>

<h3> Trial Balance </h3>

<table class='table table-bordered'>
    <thead class='table-dark'>
        <tr>
            <td><b>Account</b></td>
            <td><b>Kroners</b></td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Income</td>
            <td>$income</td>
        </tr>
        <tr>
            <td>Expenses</td>
            <td>$expenses</td>
        </tr>
        
        <tr>
            <td><b>Net Income</b></td>
            <td><b>$net_income</b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Bank Account</td>
            <td>$bank_account</td>
        </tr>
        <tr>
            <td><b>Total Assets</b></td>
            <td><b>$total_assets</b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
        </tr>
            <td>This Years Result</td>
            <td>$this_years_result</td>
        </tr>
        <tr>
            <td>Transferred From Former Years</td>
            <td>$transferred_from_former_years</td>
        </tr>
        <tr>
            <td><b>Total Liabilities</b></td>
            <td><b>$total_liabilities</b></td>
        </tr>
    </tbody>
</table>

";

