<?php
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['search'])) {
    $From = $_POST['From'];
    $To = $_POST['To'];

    // ✅ Corrected table name (should be `bus` or appropriate table)
    $query = "SELECT * FROM bus WHERE source = ? AND destination = ?";
    
    // ✅ Use prepared statements for security
    $stmt = $connection->prepare($query);
    $stmt->bind_param("ss", $From, $To);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search</title>
    <link rel="stylesheet" type="text/css" href="css/search.css">
    <style>
        /* Home Button Styling */
        .home-button {
            position: absolute;
            top: 20px;
            right: 20px;
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }
        .home-button:hover {
            background: white;
            color: black;
        }
    </style>
</head>
<body>

    <!-- Home Button -->
    <a href="index.php" class="home-button">Home</a>

    <center>
        <h1>Search Results</h1>
        <table border="1">
            <tr>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
                <th>Time</th>
                <th>Meridiem</th>
            </tr>

            <?php
            if (isset($result)) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['source']; ?></td>
                        <td><?php echo $row['destination']; ?></td>
                        <td><?php echo $row['date1']; ?></td>
                        <td><?php echo $row['time1']; ?></td>
                        <td><?php echo $row['meridiem']; ?></td>
                    </tr>
                    <?php
                }
            }
            ?>
        </table>
    </center>
</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close(); // ✅ Close statement if it was executed
}
$connection->close(); // ✅ Close database connection
?>
