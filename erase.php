<?php
include 'config.php';

//prepare the SQL query

$sql = "DELETE FROM students WHERE id=$student_id_to_delete";
// execute the query

if (mysqli_query($conn, $sql)) {
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
mysqli_close($conn);
?>