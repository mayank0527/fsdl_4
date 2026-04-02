<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    First Name: <input type="text" name="fname" value="<?= $row['first_name'] ?>"><br>
    Contact: <input type="text" name="contact" value="<?= $row['contact'] ?>"><br>
    <input type="submit" name="update">
</form>

<?php
if(isset($_POST['update'])) {
    $fname = $_POST['fname'];
    $contact = $_POST['contact'];

    $conn->query("UPDATE students SET first_name='$fname', contact='$contact' WHERE id=$id");

    header("Location: view.php");
}
?>