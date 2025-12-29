<?php
session_start();
$_SESSION['id'] = "1";
// $row['id'];
$login_status = true;
// ✅ Connect to the correct database
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// ✅ Check if session ID is set
if (!isset($_SESSION['id'])) {
    die("❌ Error: No user ID found in session. Please log in again.");
}

$id = $_SESSION['id'];

// ✅ Secure the query using prepared statements
$stmt = $connection->prepare("SELECT * FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// ✅ Check if user exists
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("❌ Error: User not found.");
}
?>

<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>

<form class="box" method="post">
    <div class="register">
        <b>NAME:</b> &nbsp; <b><?php echo htmlspecialchars($row['Name']); ?></b> <br><br>
        <b>Email_id:</b> &nbsp; <b><?php echo htmlspecialchars($row['Email_Id']); ?></b> <br><br>
        <b>Phone Number:</b> &nbsp; <b><?php echo htmlspecialchars($row['Phone_Number']); ?></b> <br><br>
    </div>
    <br>
    <a href="logout.php">LOGOUT</a> <br><br><br><br>
    <a href="Edit.php">EDIT</a>
</form>

</body>
</html>

<?php
// Close database connection
$stmt->close();
$connection->close();
?>

<html>
  <head>
    <meta>
    <title>Profile</title>
    <link rel="stylesheet" href="login.css">
  </head>
  <body>
<link rel="stylesheet" type="text/css" href="css/profile.css">
<form class="box"  method="post">
	<div class="register">
			<b>NAME:</b>
			&nbsp;
			 <b><?php echo $row['Name'];?></b>
			 <br><br>
			 
			 <b>Email_id:</b>
			&nbsp;
			 <b><?php echo $row['Email_Id'];?></b>
			 <br><br>
			 
			 <b>Phone Number:</b>
			&nbsp;
			 <b><?php echo $row['Phone_Number'];?></b>
			 <br><br>
			</div>
			<br>
			&nbsp; &nbsp;
	<a href="logout.php">LOGOUT</a>
	<br><br><br><br>
	<a href="Edit.php">EDIT</a>
</form>
</body>
</html>