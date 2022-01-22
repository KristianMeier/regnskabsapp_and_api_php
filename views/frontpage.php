<?php
include_once "templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

$database = new Database();
$connected_databse = $database->connect_to_database();

$transaction = new Transactions($connected_databse);

$all_transactions = $transaction->read_and_return_all_transactions();

$number_of_rows = $all_transactions ->rowCount();



<a href='create_transaction.php' class='btn btn-success btn-sm'> Create Transaction </a>
<a href='trial_balance.php' class='btn btn-primary btn-sm'> Trial Balance </a>

<br><br>

while (number of _of_rows > 0){}
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <td>description</td>
            <td>price</td>
            <td></td>
        </tr>
    </thead>
    <tbody>
    <tr>
        <td>kost</td>
        <td>95</td>
        <td>
            <a href="update_transaction.php" class="btn btn-primary btn-sm">update</a>
            <a href="delete_transaction.php" class="btn btn-danger btn-sm">delete</a>
        </td>
    </tr>
    <tr>
        <td>kost</td>
        <td>95</td>
        <td>
            <a href="update_transaction.php" class="btn btn-primary btn-sm">update</a>
            <a href="delete_transaction.php" class="btn btn-danger btn-sm">delete</a>
        </td>
    </tr>
    </tbody>
</table>

?>