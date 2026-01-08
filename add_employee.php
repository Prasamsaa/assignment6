<form method="post">
    Name: <input type="text" name="name"><br><br>
    Department: <input type="text" name="dept"><br><br>
    Salary: <input type="number" name="salary"><br><br>
    <input type="submit" name="save">
</form>

<?php
include "db_company.php";

if (isset($_POST['save'])) {
    mysqli_query($conn,
        "INSERT INTO employees (emp_name, department, salary)
         VALUES ('$_POST[name]','$_POST[dept]','$_POST[salary]')");

    echo "Employee Added";
}
?>