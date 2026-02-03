<?php
include 'con.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM sod WHERE id = $id";

    if(mysqli_query($conn, $sql)){
        header("Location: index.php");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>
