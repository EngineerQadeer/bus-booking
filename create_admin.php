<?php
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = 'admin';
$plain_password = 'admin123';
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (Email_Id, Password) VALUES (?, ?)";
$stmt = $connection->prepare($sql);
$stmt->bind_param("ss", $username, $hashed_password);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Admin user inserted successfully.";
} else {
    echo "❌ Error inserting admin user.";
}

$stmt->close();
$connection->close();
?>
