<?php
include "db_company.php";
$result = mysqli_query($conn, "SELECT * FROM employees");
?>

<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Department</th><th>Salary</th><th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= $row['emp_id'] ?></td>
<td><?= $row['emp_name'] ?></td>
<td><?= $row['department'] ?></td>
<td><?= $row['salary'] ?></td>
<td>
<a href="edit_employee.php?id=<?= $row['emp_id'] ?>">Edit</a> |
<a href="delete_employee.php?id=<?= $row['emp_id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>