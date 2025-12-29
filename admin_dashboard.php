<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if admin is logged in
if (!isset($_SESSION['id'])) {
    header('Location: Admin login.php');
    exit();
}

// Fetch admin information
$admin_id = $_SESSION['id'];
$stmt = $connection->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin_result = $stmt->get_result();
$admin_info = $admin_result->fetch_assoc();

// Fetch bus statistics
$total_buses_query = "SELECT COUNT(*) as total FROM bus";
$total_buses_result = mysqli_query($connection, $total_buses_query);
if ($total_buses_result && mysqli_num_rows($total_buses_result) > 0) {
    $total_buses = mysqli_fetch_assoc($total_buses_result)['total'];
} else {
    $total_buses = 'N/A';
    error_log('Error fetching total buses: ' . mysqli_error($connection));
}

// Fetch booking statistics
$total_bookings_query = "SELECT COUNT(*) as total FROM book";
$total_bookings_result = mysqli_query($connection, $total_bookings_query);
if ($total_bookings_result && mysqli_num_rows($total_bookings_result) > 0) {
    $total_bookings = mysqli_fetch_assoc($total_bookings_result)['total'];
} else {
    $total_bookings = 'N/A';
    error_log('Error fetching total bookings: ' . mysqli_error($connection));
}

// Fetch user statistics
$total_users_query = "SELECT COUNT(*) as total FROM user";
$total_users_result = mysqli_query($connection, $total_users_query);
if ($total_users_result && mysqli_num_rows($total_users_result) > 0) {
    $total_users = mysqli_fetch_assoc($total_users_result)['total'];
} else {
    $total_users = 'N/A';
    error_log('Error fetching total users: ' . mysqli_error($connection));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Easy Journey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f4f6fa;
            background-image: none;
            min-height: 100vh;
            color: #222;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #fff;
            color: #222;
            box-shadow: 0 4px 15px rgba(100, 150, 200, 0.1);
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 24px;
            color: #2c3e50;
        }
        
        .header h1 span {
            color: #3498db;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info span {
            margin-right: 15px;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .user-info a {
            color: #fff;
            text-decoration: none;
            padding: 8px 15px;
            background-color: #2563eb;
            border-radius: 6px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .user-info a i {
            margin-right: 6px;
        }
        
        .user-info a:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e6f0fb;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(100, 150, 200, 0.15);
        }
        
        .card h2 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .card .number {
            font-size: 36px;
            font-weight: bold;
            color: #3498db;
        }
        
        .card .icon {
            font-size: 48px;
            color: #3498db;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background-color: #2563eb;
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            border: 1px solid #e6f0fb;
        }
        
        .action-btn i {
            margin-right: 10px;
            color: #fff;
            font-size: 18px;
        }
        
        .action-btn:hover {
            background-color: #1e40af;
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(100, 150, 200, 0.15);
        }
        
        .action-btn:hover i {
            color: #fff;
        }
        
        .bus-list {
            margin-top: 30px;
            background-color: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            border: 1px solid #e6f0fb;
        }
        
        .bus-list h2 {
            margin-bottom: 20px;
            color: #2c3e50;
            border-bottom: 2px solid #e6f0fb;
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            color: #222;
        }
        
        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e6f0fb;
        }
        
        table th {
            background-color: #2563eb;
            color: #fff;
            font-weight: 600;
        }
        
        table tr:hover {
            background-color: #e0e7ff;
        }
        
        .action-icon {
            color: #3498db;
            margin-right: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .action-icon:hover {
            color: #2980b9;
        }
        
        .delete-icon {
            color: #e74c3c;
        }
        
        .delete-icon:hover {
            color: #c0392b;
        }
        
        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .user-info {
                margin-top: 15px;
            }
            
            .bus-list {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Easy <span>Journey</span> - Admin Dashboard</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($admin_info['Name'] ?? 'Admin'); ?></span>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="dashboard-cards">
            <div class="card">
                <div class="icon"><i class="fas fa-bus"></i></div>
                <h2>Total Buses</h2>
                <div class="number"><?php echo $total_buses; ?></div>
            </div>
            <div class="card">
                <div class="icon"><i class="fas fa-ticket-alt"></i></div>
                <h2>Total Bookings</h2>
                <div class="number"><?php echo $total_bookings; ?></div>
            </div>
            <div class="card">
                <div class="icon"><i class="fas fa-users"></i></div>
                <h2>Total Users</h2>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
        </div>

        <div class="actions">
            <a href="admin bus register.php" class="action-btn"><i class="fas fa-plus"></i> Add New Bus</a>
            <a href="admin_bookings.php" class="action-btn"><i class="fas fa-ticket-alt"></i> Manage Bookings</a>
            <a href="all bus.php" class="action-btn"><i class="fas fa-list"></i> View All Buses</a>
            <a href="index.php" class="action-btn"><i class="fas fa-home"></i> Main Website</a>
        </div>

        <div class="bus-list">
            <h2>Recent Buses</h2>
            <table>
                <thead>
                    <tr>
                        <th>Bus Name</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch recent buses
                    $recent_buses_query = "SELECT * FROM bus ORDER BY id DESC LIMIT 5";
                    $recent_buses_result = mysqli_query($connection, $recent_buses_query);
                    if ($recent_buses_result && mysqli_num_rows($recent_buses_result) > 0) {
                        while ($bus = mysqli_fetch_assoc($recent_buses_result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($bus['BusName'] ?? 'N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($bus['source'] ?? 'N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($bus['destination'] ?? 'N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($bus['date1'] ?? 'N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($bus['time1'] . ' ' . ($bus['meridiem'] ?? '')) . "</td>";
                            echo "<td>" . htmlspecialchars($bus['type'] ?? 'Standard') . "</td>";
                            echo "<td>
                                <a href='Edit.php?id=" . $bus['id'] . "' title='Edit'><i class='fas fa-edit action-icon'></i></a>
                                <a href='#' onclick='confirmDelete(" . $bus['id'] . ")' title='Delete'><i class='fas fa-trash action-icon delete-icon'></i></a>
                                <a href='busdetails.php?id=" . $bus['id'] . "' title='View Details'><i class='fas fa-eye action-icon'></i></a>
                                </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center'>No buses found or error: " . htmlspecialchars(mysqli_error($connection)) . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this bus?")) {
                window.location.href = "delete_bus.php?id=" + id;
            }
        }
    </script>
</body>
</html>