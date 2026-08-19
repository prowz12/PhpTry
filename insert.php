<?php
include 'config.php';
//Prepare  the SQL quer//
$sql = "INSER INTO students(firstname, lastname, email,) VALUES ('Alice', 'Chebarbar', 'chebarbar@gmail.com')";
//Execute the query//
if (mysqli_query($conn, $sql)) {
    echo "New record created successfully";
} else {
    echo "Error inserting record:" . mysqli_error($conn);
}

mysqli_close($conn);
?>