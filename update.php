<?php
include 'con.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM sod WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
</head>
<body>
    <h2>Update Student</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        First Name: <input type="text" name="fname" value="<?php echo $row['fname']; ?>" required><br><br>
        Last Name: <input type="text" name="lname" value="<?php echo $row['lname']; ?>" required><br><br>
        <input type="submit" name="update" value="Update">
    </form>
    <br>
    <a href="index.php">Back to List</a>
</body>
</html>

<?php
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];

    $sql = "UPDATE sod SET fname='$fname', lname='$lname' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        header("Location: index.php");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
