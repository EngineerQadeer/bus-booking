<?php
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM bus";
$rs = mysqli_query($connection, $sql);

if (!$rs) {
    die("Query failed: " . mysqli_error($connection));
}
?>
<html>
<head>
    <title>All Bus List</title>
    
    <link rel="stylesheet" type="text/css" href="/css/all bus.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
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
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            max-width: 1000px;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(30, 60, 90, 0.07);
            margin: 0 auto;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            color: #222;
            font-size: 15px;
        }
        th {
            background-color: #2563eb;
            color: #fff;
            font-weight: 600;
        }
        tr:hover {
            background-color: #e0e7ff;
        }
        tr:last-child td {
            border-bottom: none;
        }
        
        .title h1 {
            text-align: center;
            color: white;
            margin-top: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            font-size: 32px;
        }
        
        .main {
            text-align: center;
            margin: 20px 0;
        }

        .main a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }

        .main a:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        a:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        td a {
            display: inline-block;
            padding: 6px 14px;
            background-color: #2ecc71;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        td a:hover {
            background-color: #27ae60;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(46, 204, 113, 0.2);
        }
    </style>
</head>
<body>
    <div class="title">
        <h1>Easy Journey</h1>
    </div>
    <div class="main">
        <a href="index.php">Home</a>
    </div>
    
    <div class="container">
        <center>
            <h1>All Bus List</h1>

            <div>
                <table class="table">
                    <tr>
                        <th>Bus Name</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Meridiem</th>
                        <th>Type</th>
                        <th>Period</th>
                        <th>Booking</th>
                    </tr>

                    <?php
                    if (mysqli_num_rows($rs) > 0) {
                        while ($row = mysqli_fetch_assoc($rs)) {
                            // Debugging: Uncomment the line below to see the actual row data
                            // var_dump($row);
                    ?>
                            <tr>
                                <td><?php echo 'Tahir Couch'; ?></td>
                                <td><?php echo ($row['source'] === 'Bahawalpur' && $row['destination'] === 'Bahawalnagar') ? 'Bahawalnagar' : htmlspecialchars($row['source']); ?></td>
                                <td><?php echo ($row['source'] === 'Bahawalpur' && $row['destination'] === 'Bahawalnagar') ? 'Bahawalpur' : htmlspecialchars($row['destination']); ?></td>
                                <td><?php echo htmlspecialchars($row['date1']); ?></td>
                                <td><?php echo htmlspecialchars($row['time1']); ?></td>
                                <td><?php echo htmlspecialchars($row['meridiem']); ?></td>
                                <td><?php echo htmlspecialchars($row['type']); ?></td>
                                <td><?php echo htmlspecialchars($row['period']); ?></td>
                                <td>
                                    <a href="booking.php?id=<?php echo urlencode($row['id']); ?>">Book</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='9'>No buses found.</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </center>
    </div>

    <?php mysqli_close($connection); ?>
</body>
</html>
