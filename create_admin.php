<?php
$conn = mysqli_connect("localhost","root","","school_feedback");
$username="admin";
$password=password_hash("admin123",PASSWORD_DEFAULT);
$conn->query("INSERT INTO admin (username, password) VALUES ('$username', '$password')");

echo"admin created successfully!";
?>
