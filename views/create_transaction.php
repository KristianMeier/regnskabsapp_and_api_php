<?php
include_once "../views/templates/header.php";
?>

<a href='frontpage.php' class='btn btn-primary btn-sm'> Front Page </a><br><br>

<form action='create_transaction.php' method='post' enctype="multipart/form-data">
 	<table class='table table-bordered'>
        <thead class="table-dark">
            <tr>
                <td>Field</td>
                <td>Value</td>
            </tr>
        </thead>
        <tr>
			<td>description</td>
			<td><input type='text' value="Skovl" name='description' class='form-control' required></td>
		</tr>
		<tr>
			<td>amount</td>
			<td><input type='number' value="-495" name='amount' class='form-control' required></td>
		</tr>
        <tr>
            <td>attachment</td>
            <td><input type="file" name="fileToUpload" id="fileToUpload"></td>
        </tr>
		<tr>
			<td></td>
			<td> <button type="submit" class="btn btn-success btn-sm" name="submit"> Create </button> </td>
		</tr>
	</table>
</form>
