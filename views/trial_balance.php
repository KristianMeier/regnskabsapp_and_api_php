<?php
include_once "templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

?>

<a href='frontpage.php' class='btn btn-primary btn-sm'> Frontpage </a>

<br><br>

<h3> Trial Balance </h3>

<table class='table table-bordered'>
    <thead class="table-dark">
        <tr>
            <td><b>Account</b></td>
            <td><b>Kroners</b></td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Income</td>
            <td>100</td>
        </tr>
        <tr>
            <td>Expenses</td>
            <td>-80</td>
        </tr>
        <tr>
            <td><b>Net Income</b></td>
            <td><b>20</b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Bank Account</td>
            <td>45</td>
        </tr>
        <tr>
            <td><b>Total Assets</b></td>
            <td><b>45</b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
        </tr>
            <td>This Years Result</td>
            <td>20</td>
        </tr>
        <tr>
            <td>Transfered From Former Years</td>
            <td>25</td>
        </tr>
        <tr>
            <td><b>Total Liabilities</b></td>
            <td><b>45</b></td>
        </tr>
    </tbody>
</table>