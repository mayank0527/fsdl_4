<?php
include 'db.php';

$result = $conn->query("SELECT * FROM students");


echo "<div class='container mt-5'>";
echo "<h2 class='text-center mb-4'>Student Records</h2>";

echo "<table class='table table-bordered table-striped'>";
echo "<tr class='table-dark'>
<th>ID</th>
<th>Name</th>
<th>Roll No</th>
<th>Contact</th>
<th>Actions</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['first_name']} {$row['last_name']}</td>
    <td>{$row['roll_no']}</td>
    <td>{$row['contact']}</td>
    <td>
        <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
        <a href='update.php?id={$row['id']}' class='btn btn-warning btn-sm'>Update</a>
    </td>
    </tr>";
}

echo "</table>";
echo "</div>";