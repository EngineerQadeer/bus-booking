<?php
// Database connection
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize query
if (isset($_GET['p_id']) && !empty($_GET['p_id'])) {
    // If a specific bus ID is provided, show only that bus
    $bus_id = intval($_GET['p_id']);
    $stmt = $connection->prepare("SELECT * FROM bus WHERE id = ?");
    $stmt->bind_param("i", $bus_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        echo "<p style='color:red;'>No bus found with ID: " . htmlspecialchars($bus_id) . "</p>";
    }
} else {
    // If no bus ID is provided, show all buses (timetable)
    $result = mysqli_query($connection, "SELECT * FROM bus ORDER BY date1 ASC");
}
?>

<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Bus Details - Easy Journey</title>
    <link rel="stylesheet" type="text/css" href="css/busdetails.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        body {
            background-color: #f4f6fa;
            background-image: none;
            min-height: 100vh;
            color: #222;
        }
        .navbar, .header, .sidebar {
            background-color: #fff;
            color: #222;
        }
        .navbar a, .header a, .sidebar a {
            color: #2563eb;
        }
        .navbar a:hover, .header a:hover, .sidebar a:hover {
            background-color: #e0e7ff;
            color: #1e40af;
        }
        .main-content, .dashboard-content, .content {
            background-color: #fff;
            color: #222;
        }
        .main-content h1, .dashboard-content h1, .content h1 {
            color: #1e293b;
        }
        .btn, .action-btn {
            background-color: #2563eb;
            color: #fff;
        }
        .btn:hover, .action-btn:hover {
            background-color: #1e40af;
        }
        table {
            background-color: #fff;
            color: #222;
        }
        th {
            background-color: #2563eb;
            color: #fff;
        }
        tr:hover {
            background-color: #e0e7ff;
        }
        header {
            padding: 20px;
        }
        .title {
            text-align: center;
            margin-bottom: 20px;
        }
        .main {
            text-align: right;
            margin-bottom: 20px;
        }
        .main a {
            display: inline-block;
            padding: 8px 15px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 10px;
        }
        .main a:hover {
            background-color: #2980b9;
        }
        h2 {
            color: #2c3e50;
        }
        table {
            width: 90%;
            border-collapse: collapse;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .no-buses {
            text-align: center;
            color: #e74c3c;
            margin: 30px 0;
            font-size: 18px;
        }
        .book-btn {
            display: inline-block;
            padding: 6px 12px;
            background-color: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .book-btn:hover {
            background-color: #27ae60;
        }
    </style>
</head>

<body>
    <header>
        <div class="title">
            <h1>Easy Journey</h1>
        </div>
        <div class="main">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="user dashboard.php"><i class="fas fa-user"></i> Dashboard</a>
        </div>

        <center>
            <h2>Bus Timetable</h2>
            <?php if (isset($result) && $result->num_rows > 0) { ?>
            <table border="1">
                <tr>
                    <th>Bus Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Type</th>
                    <th>Period</th>
                    <th>Action</th>
                </tr>

                <?php
                while ($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['BusName'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['source']); ?></td>
                        <td><?php echo htmlspecialchars($row['destination']); ?></td>
                        <td><?php echo htmlspecialchars($row['date1']); ?></td>
                        <td><?php echo htmlspecialchars($row['time1'] . ' ' . $row['meridiem']); ?></td>
                        <td><?php echo htmlspecialchars($row['type'] ?? 'Standard'); ?></td>
                        <td><?php echo htmlspecialchars($row['period'] ?? 'Regular'); ?></td>
                        <td><a href="booking.php?id=<?php echo $row['id']; ?>" class="book-btn"><i class="fas fa-ticket-alt"></i> Book Now</a></td>
                    </tr>
                <?php
                }
                ?>
            </table>
            <?php } else { ?>
                <p class="no-buses">No buses available at this time.</p>
            <?php } ?>
        </center>
    </header>
</body>
</html>

<?php
// Close connection
if (isset($stmt)) {
    $stmt->close();
}
$connection->close();
?>
