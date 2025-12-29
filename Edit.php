<?php
session_start();
$_SESSION['id'] = "1";
// $row['id'];
$login_status = true;
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

// Check connection
if (!$connection) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// Check if session ID is set
if (!isset($_SESSION['id'])) {
    die("❌ Error: No user ID found in session. Please log in again.");
}

$id = $_SESSION['id'];

// Use prepared statement to fetch user details
$stmt = $connection->prepare("SELECT * FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if the user exists
if ($result->num_rows === 0) {
    die("❌ Error: User not found.");
}

$row = $result->fetch_assoc();

if (isset($_POST['submit']) && $_POST['submit'] == "Update") {
    $Name = $_POST['a'];
    $Email_Id = $_POST['b'];
    $Password = $_POST['d'];
    $Phone_Number = $_POST['c'];

    // Use prepared statement to update user details
    $update_stmt = $connection->prepare("UPDATE user SET Name=?, Email_Id=?, Password=?, Phone_Number=? WHERE id=?");
    $update_stmt->bind_param("ssssi", $Name, $Email_Id, $Password, $Phone_Number, $id);
    
    if ($update_stmt->execute()) {
        echo "✅ Your record has been updated successfully!";
    } else {
        echo "❌ Error updating record: " . $connection->error;
    }

    $update_stmt->close();
}

$stmt->close();
$connection->close();
?>

<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
    <link rel="stylesheet" type="text/css" href="css/registrationcss.css">

    <div class="main">
        <a href="index.php">Home</a>
        <a href="admin register.php">Admin</a>
    </div>

    <form class="box" method="post">
        <h1>Edit Profile</h1>
        <input type="text" name="a" value="<?php echo htmlspecialchars($row['Name']); ?>" required />
        <input type="email" name="b" value="<?php echo htmlspecialchars($row['Email_Id']); ?>" required />
        <input type="password" name="d" value="<?php echo htmlspecialchars($row['Password']); ?>" required />
        <input type="number" name="c" value="<?php echo htmlspecialchars($row['Phone_Number']); ?>" required />
        <input type="submit" name="submit" value="Update" />
    </form>
</body>
</html>
