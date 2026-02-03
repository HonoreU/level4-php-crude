<?php
include 'con.php';

if(isset($_POST['fname']) && isset($_POST['lname'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];

    $sql = "INSERT INTO sod (fname, lname) VALUES ('$fname', '$lname')";

    if(mysqli_query($conn, $sql)){
        echo "Record added successfully! <a href='index.php'>View Students</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
