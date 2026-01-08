<?php
$conn = mysqli_connect("localhost", "root", "", "transaction_db");

if (!$conn) {
    die("Connection Failed");
}
mysqli_autocommit($conn, FALSE);

try {
    mysqli_query($conn, "INSERT INTO account (name, balance)
                         VALUES ('Ram', 5000)");

    mysqli_query($conn, "INSERT INTO account (wrong_column, balance)
                         VALUES ('Shyam', 3000)");

    mysqli_commit($conn);
    echo "Transaction Successful";

} catch (Exception $e) {

    mysqli_rollback($conn);
    echo "Transaction Failed. Rolled Back";
}

mysqli_close($conn);
?>