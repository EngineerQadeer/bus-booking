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

// Handle ticket cancellation
if (isset($_POST['cancel_ticket']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);

    // Fetch booking details for refund logic
    $fetch_stmt = $connection->prepare("SELECT amount_paid, payment_method, date1 FROM book WHERE id = ?");
    if ($fetch_stmt) {
        $fetch_stmt->bind_param("i", $booking_id);
        $fetch_stmt->execute();
        $fetch_stmt->bind_result($amount_paid, $payment_method, $journey_date);
        $fetch_stmt->fetch();
        $fetch_stmt->close();
    } else {
        $error_message = "Error preparing statement for refund: " . $connection->error;
    }

    $today = date('Y-m-d');
    $refund_percent = 0;
    if ($today < $journey_date) {
        $refund_percent = 0.9; // 90% refund before journey date
    } elseif ($today == $journey_date) {
        $refund_percent = 0.5; // 50% refund on journey date
    } else {
        $refund_percent = 0;   // No refund after journey date
    }
    $refund_amount = $amount_paid * $refund_percent;

    // Update status, refund_status, and refund_amount
    $update_stmt = $connection->prepare("UPDATE book SET refund_status='pending', refund_amount=?, Status='cancelled' WHERE id=?");
    if ($update_stmt) {
        $update_stmt->bind_param("di", $refund_amount, $booking_id);
        $update_stmt->execute();
        $update_stmt->close();
    } else {
        $error_message = "Error preparing update statement for cancellation: " . $connection->error;
    }
    $refund_message = "Refund: Rs. " . number_format($refund_amount) . " will be returned via " . htmlspecialchars($payment_method) . ".";

    if (true) {
        $success_message = "Booking cancelled successfully! " . $refund_message;
    } else {
        $error_message = "Error cancelling booking: " . $connection->error;
    }
}

// Handle ticket confirmation
if (isset($_POST['confirm_ticket']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    // For demo: set status to 'confirmed' in the database
    // If you don't have a Status column, add it: ALTER TABLE book ADD COLUMN Status VARCHAR(20) DEFAULT 'pending';
    $confirm_stmt = $connection->prepare("UPDATE book SET Status='confirmed' WHERE id = ?");
    $confirm_stmt->bind_param("i", $booking_id);
    if ($confirm_stmt->execute()) {
        $success_message = "Booking confirmed successfully!";
    } else {
        $error_message = "Error confirming booking: " . $connection->error;
    }
    $confirm_stmt->close();
}

// Handle search filter
$where_clause = "1=1"; // Always true condition to start
$params = [];
$types = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = "%" . $_GET['search'] . "%";
    $where_clause .= " AND (Name LIKE ? OR Email_Id LIKE ? OR BusName LIKE ? OR source LIKE ? OR destination LIKE ?)";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= "sssss";
}

// Handle tab selection
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'all';

// Adjust bookings query based on tab
if ($active_tab === 'confirmed') {
    $where_clause .= " AND Status='confirmed'";
} elseif ($active_tab === 'cancelled') {
    $where_clause .= " AND Status='cancelled'";
}

// Get all bookings with optional search filter
$query = "SELECT * FROM book WHERE $where_clause ORDER BY id DESC";

if (!empty($params)) {
    $stmt = $connection->prepare($query);
    if ($stmt) {
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $bookings_result = $stmt->get_result();
    } else {
        $error_message = "Error preparing statement: " . $connection->error;
        $bookings_result = false;
    }
} else {
    $bookings_result = mysqli_query($connection, $query);
    $stmt = null; // No statement to close
}

// Count bookings by status
$total_bookings_query = "SELECT COUNT(*) as total FROM book";
$total_bookings_result = mysqli_query($connection, $total_bookings_query);
$total_bookings = mysqli_fetch_assoc($total_bookings_result)['total'];

// Count confirmed bookings
$confirmed_query = "SELECT COUNT(*) as total FROM book WHERE Status='confirmed'";
$confirmed_result = mysqli_query($connection, $confirmed_query);
$total_confirmed = mysqli_fetch_assoc($confirmed_result)['total'];

// Count cancelled bookings
$cancelled_query = "SELECT COUNT(*) as total FROM book WHERE Status='cancelled'";
$cancelled_result = mysqli_query($connection, $cancelled_query);
$total_cancelled = mysqli_fetch_assoc($cancelled_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin Dashboard</title>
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
        
        .container {
            width: 95%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background-color: white;
            color: #2c3e50;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(100, 150, 200, 0.1);
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        
        .header h1 span {
            color: #3498db;
        }
        
        .header-links a {
            color: #3498db;
            margin-left: 15px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            padding: 8px 15px;
            border-radius: 6px;
        }
        
        .header-links a i {
            margin-right: 6px;
        }
        
        .header-links a:hover {
            background-color: #e4f1fe;
            color: #2980b9;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            flex: 1;
            min-width: 200px;
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid #e6f0fb;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(100, 150, 200, 0.15);
        }
        
        .stat-card h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #3498db;
        }
        
        .stat-card .icon {
            font-size: 42px;
            color: #3498db;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        
        .stat-card.confirmed .icon,
        .stat-card.confirmed .number {
            color: #2ecc71;
        }
        
        .stat-card.cancelled .icon,
        .stat-card.cancelled .number {
            color: #e74c3c;
        }
        
        .search-bar {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            margin-bottom: 20px;
            border: 1px solid #e6f0fb;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
        }
        
        .search-input {
            flex: 1;
            padding: 14px 15px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #fcfdff;
        }
        
        .search-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        
        .btn {
            display: inline-block;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .btn-danger {
            background-color: #e74c3c;
            box-shadow: 0 4px 6px rgba(231, 76, 60, 0.2);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        
        .btn-danger:hover {
            box-shadow: 0 6px 8px rgba(231, 76, 60, 0.3);
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 12px;
            animation: fadeIn 0.5s ease;
            border: 1px solid transparent;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e6f0fb;
        }
        
        .bookings-table th, 
        .bookings-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e6f0fb;
        }
        
        .bookings-table th {
            background-color: #f5f9ff;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .bookings-table tr:hover {
            background-color: #f5f9ff;
        }
        
        .bookings-table .actions {
            display: flex;
            gap: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .status-confirmed {
            background-color: #d4f8e8;
            color: #1d7d4e;
        }
        
        .status-pending {
            background-color: #ffefd9;
            color: #945c25;
        }
        
        .status-cancelled {
            background-color: #ffe5e5;
            color: #b42424;
        }
        
        .no-bookings {
            text-align: center;
            padding: 40px 0;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            border: 1px solid #e6f0fb;
        }
        
        .action-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            transition: all 0.3s;
            cursor: pointer;
            color: white;
        }
        
        .view-icon {
            background-color: #3498db;
        }
        
        .view-icon:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .cancel-icon {
            background-color: #e74c3c;
        }
        
        .cancel-icon:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(231, 76, 60, 0.2);
        }
        
        @media (max-width: 768px) {
            .stats {
                flex-direction: column;
            }
            
            .stat-card {
                width: 100%;
            }
            
            .bookings-table {
                display: block;
                overflow-x: auto;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .header-links {
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Manage <span>Bookings</span></h1>
        <div class="header-links">
            <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="admin bus register.php"><i class="fas fa-plus"></i> Add Bus</a>
            <a href="all bus.php"><i class="fas fa-list"></i> All Buses</a>
            <a href="index.php"><i class="fas fa-home"></i> Main Website</a>
        </div>
    </div>

    <div class="container">
        <div class="tabs" style="display:flex;gap:10px;margin-bottom:20px;">
            <a href="admin_bookings.php?tab=all" class="btn" style="background-color:<?php echo $active_tab==='all'?'#2563eb':'#e0e7ff'; ?>;color:<?php echo $active_tab==='all'?'#fff':'#2563eb'; ?>;">All Bookings</a>
            <a href="admin_bookings.php?tab=confirmed" class="btn" style="background-color:<?php echo $active_tab==='confirmed'?'#2ecc71':'#e0e7ff'; ?>;color:<?php echo $active_tab==='confirmed'?'#fff':'#2563eb'; ?>;">Confirmed Bookings</a>
            <a href="admin_bookings.php?tab=cancelled" class="btn" style="background-color:<?php echo $active_tab==='cancelled'?'#e74c3c':'#e0e7ff'; ?>;color:<?php echo $active_tab==='cancelled'?'#fff':'#2563eb'; ?>;">Cancelled Bookings</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-ticket-alt"></i></div>
                <h2>Total Bookings</h2>
                <div class="number"><?php echo $total_bookings; ?></div>
            </div>
            <div class="stat-card confirmed">
                <div class="icon"><i class="fas fa-check-circle"></i></div>
                <h2>Confirmed Bookings</h2>
                <div class="number"><?php echo $total_confirmed; ?></div>
            </div>
            <div class="stat-card cancelled">
                <div class="icon"><i class="fas fa-times-circle"></i></div>
                <h2>Cancelled Bookings</h2>
                <div class="number"><?php echo $total_cancelled; ?></div>
            </div>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="search-bar">
            <form class="search-form" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Search by name, email, bus, source or destination..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="btn"><i class="fas fa-search"></i> Search</button>
                <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                    <a href="admin_bookings.php" class="btn"><i class="fas fa-times"></i> Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (mysqli_num_rows($bookings_result) > 0): ?>
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Passenger</th>
                        <th>Bus Name</th>
                        <th>Journey</th>
                        <th>Date & Time</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($booking['Name']); ?></strong><br>
                                <small><?php echo htmlspecialchars($booking['Email_Id']); ?></small>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($booking['BusName'] ?? 'N/A'); ?></strong><br>
                                <small>Bus ID: <?php echo htmlspecialchars($booking['id'] ?? 'N/A'); ?></small>
                            </td>
                            <td>
                                <span><?php echo htmlspecialchars($booking['source'] ?? 'N/A'); ?></span> → 
                                <span><?php echo htmlspecialchars($booking['destination'] ?? 'N/A'); ?></span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($booking['date1'] ?? 'N/A'); ?></strong><br>
                                <small><?php echo htmlspecialchars($booking['time1'] . ' ' . ($booking['meridiem'] ?? '')); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($booking['type'] ?? 'Standard'); ?></td>
                            <td>
                                <?php 
                                $status = isset($booking['Status']) ? $booking['Status'] : 'Pending';
                                if ($status === 'confirmed') {
                                    $status_class = 'status-confirmed';
                                } elseif ($status === 'cancelled') {
                                    $status_class = 'status-cancelled';
                                } else {
                                    $status_class = 'status-pending';
                                }
                                ?>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars(ucfirst($status)); ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="view_booking.php?id=<?php echo $booking['id']; ?>" class="action-icon view-icon" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if ($status !== 'confirmed' && $status !== 'cancelled'): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to confirm this booking?');">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="confirm_ticket" class="action-icon view-icon" title="Confirm Booking" style="background-color: #2ecc71;"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="cancel_ticket" class="action-icon cancel-icon" title="Cancel Booking">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                <?php elseif ($status === 'confirmed'): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this confirmed booking?');">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="cancel_ticket" class="action-icon cancel-icon" title="Cancel Confirmed Booking">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-bookings">
                <i class="fas fa-ticket-alt" style="font-size: 48px; color: #3498db; margin-bottom: 15px;"></i>
                <h2>No bookings found</h2>
                <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                    <p>No bookings match your search criteria.</p>
                    <a href="admin_bookings.php" class="btn" style="margin-top: 15px;">Clear Search</a>
                <?php else: ?>
                    <p>There are no bookings in the system yet.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

<?php 
if (isset($stmt) && $stmt) {
    $stmt->close();
}
$connection->close(); 
?>