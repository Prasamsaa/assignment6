<?php
include "db_company.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM employees WHERE emp_id=$id");
$row = mysqli_fetch_assoc($data);
    
if (isset($_POST['update'])) {
    mysqli_query($conn,
        "UPDATE employees SET
         emp_name='$_POST[name]',
         department='$_POST[dept]',
         salary='$_POST[salary]'
         WHERE emp_id=$id");

    header("Location: view_employee.php");
}
?>

<form method="post">
    Name: <input type="text" name="name" value="<?= $row['emp_name'] ?>"><br><br>
    Department: <input type="text" name="dept" value="<?= $row['department'] ?>"><br><br>
    Salary: <input type="number" name="salary" value="<?= $row['salary'] ?>"><br><br>
    <input type="submit" name="update" value="Update">
</form>