<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

// Handle ticket cancellation
if (isset($_POST['cancel_ticket']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);

    // Fetch booking details for refund logic
    $fetch_stmt = $connection->prepare("SELECT amount_paid, payment_method, date1 FROM book WHERE id = ?");
    $fetch_stmt->bind_param("i", $booking_id);
    $fetch_stmt->execute();
    $fetch_stmt->bind_result($amount_paid, $payment_method, $journey_date);
    $fetch_stmt->fetch();
    $fetch_stmt->close();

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

    // For demo: update refund info before deleting (optional, comment out if not needed)
    $update_stmt = $connection->prepare("UPDATE book SET refund_amount=?, refund_status='pending' WHERE id=?");
    $update_stmt->bind_param("ii", $refund_amount, $booking_id);
    $update_stmt->execute();
    $update_stmt->close();

    // Show refund info to user (for demo)
    $success_message = "Booking cancelled successfully! Refund: Rs. " . number_format($refund_amount) . " will be returned via " . htmlspecialchars($payment_method) . ".";

    // Delete booking record
    $delete_stmt = $connection->prepare("DELETE FROM book WHERE id = ?");
    $delete_stmt->bind_param("i", $booking_id);

    if (!$delete_stmt->execute()) {
        $error_message = "Error cancelling booking: " . $connection->error;
    }
    $delete_stmt->close();
}

// Get user email
$user_stmt = $connection->prepare("SELECT Email_Id FROM user WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_email = "";

if ($user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    $user_email = $user_data['Email_Id'];
}
$user_stmt->close();

// Get all bookings for the user
$bookings_stmt = $connection->prepare("SELECT * FROM book WHERE user_id = ? ORDER BY id DESC");
$bookings_stmt->bind_param("i", $user_id);
$bookings_stmt->execute();
$bookings_result = $bookings_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Easy Journey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f7ff;
            background-image: linear-gradient(135deg, #f0f7ff 0%, #e4f1fe 100%);
            min-height: 100vh;
            color: #333;
            padding-bottom: 50px;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background-color: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: fadeInDown 0.8s ease;
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header h1 {
            color: #3498db;
            font-size: 24px;
            display: flex;
            align-items: center;
        }
        
        .header h1 i {
            margin-right: 10px;
            font-size: 28px;
        }
        
        .header-links {
            display: flex;
            gap: 15px;
        }
        
        .header-links a {
            display: inline-block;
            padding: 8px 15px;
            text-decoration: none;
            color: #3498db;
            background-color: #f0f7ff;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 14px;
        }
        
        .header-links a:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);
        }
        
        .header-links a i {
            margin-right: 5px;
        }
        
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .alert i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .booking-card {
            background-color: white;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s;
            animation: fadeIn 0.8s ease;
            animation-delay: calc(var(--order) * 0.1s);
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .booking-header {
            background-color: #3498db;
            background-image: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .booking-header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .booking-header h2 i {
            margin-right: 8px;
        }
        
        .booking-header span {
            font-size: 14px;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .booking-date {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            color: #555;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
        
        .booking-date i {
            margin-right: 8px;
            color: #3498db;
        }
        
        .date-divider {
            margin: 0 15px;
            color: #ccc;
        }
        
        .booking-details {
            padding: 20px;
        }
        
        .booking-details p {
            margin: 10px 0;
            display: flex;
            align-items: center;
        }
        
        .label {
            display: inline-block;
            width: 120px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        
        .value {
            color: #333;
            font-size: 15px;
        }
        
        .booking-actions {
            background-color: #f8f9fa;
            padding: 15px 20px;
            text-align: right;
            border-top: 1px solid #eee;
        }
        
        .btn-cancel {
            display: inline-block;
            background-color: #e74c3c;
            background-image: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(231, 76, 60, 0.2);
        }
        
        .btn-cancel:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 8px rgba(231, 76, 60, 0.3);
        }
        
        .btn-cancel i {
            margin-right: 5px;
        }
        
        .no-bookings {
            text-align: center;
            padding: 60px 0;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            animation: fadeIn 1s ease;
        }
        
        .no-bookings i {
            font-size: 80px;
            color: #3498db;
            margin-bottom: 20px;
            opacity: 0.8;
        }
        
        .no-bookings h2 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .no-bookings p {
            color: #7f8c8d;
            margin-bottom: 25px;
            font-size: 16px;
        }
        
        .btn-find {
            display: inline-block;
            background-color: #3498db;
            background-image: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .btn-find:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        
        .btn-find i {
            margin-right: 8px;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }
            
            .header-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .booking-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .booking-header span {
                align-self: flex-start;
            }
            
            .booking-date {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .date-divider {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ticket-alt"></i> My Bookings</h1>
            <div class="header-links">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="user dashboard.php"><i class="fas fa-user"></i> Dashboard</a>
                <a href="busdetails.php"><i class="fas fa-bus"></i> Bus Timetable</a>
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

        <?php if ($bookings_result->num_rows > 0): ?>
            <?php 
            $order = 0;
            while($booking = $bookings_result->fetch_assoc()): 
                $order++;
            ?>
                <div class="booking-card" style="--order: <?php echo $order; ?>">
                    <div class="booking-header">
                        <h2><i class="fas fa-route"></i> <?php echo htmlspecialchars($booking['source']); ?> to <?php echo htmlspecialchars($booking['destination']); ?></h2>
                        <span>Booking #<?php echo $booking['id']; ?></span>
                    </div>
                    <div class="booking-date">
                        <i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($booking['date1']); ?>
                        <span class="date-divider">|</span>
                        <i class="far fa-clock"></i> <?php echo htmlspecialchars($booking['time1'] . ' ' . $booking['meridiem']); ?>
                    </div>
                    <div class="booking-details">
                        <p>
                            <span class="label"><i class="fas fa-bus"></i> Bus Name:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['BusName'] ?? 'N/A'); ?></span>
                        </p>
                        <p>
                            <span class="label"><i class="fas fa-tags"></i> Type:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['type'] ?? 'Standard'); ?></span>
                        </p>
                        <p>
                            <span class="label"><i class="fas fa-user"></i> Name:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['Name']); ?></span>
                        </p>
                        <p>
                            <span class="label"><i class="fas fa-envelope"></i> Email:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['Email_Id']); ?></span>
                        </p>
                        <p>
                            <span class="label"><i class="fas fa-phone"></i> Phone:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['Phone_Number']); ?></span>
                        </p>
                    </div>
                    <div class="booking-actions">
                        <form method="post" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                            <button type="submit" name="cancel_ticket" class="btn-cancel">
                                <i class="fas fa-times-circle"></i> Cancel Booking
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-bookings">
                <i class="fas fa-ticket-alt"></i>
                <h2>No bookings found</h2>
                <p>You haven't made any bus bookings yet.</p>
                <a href="busdetails.php" class="btn-find">
                    <i class="fas fa-search"></i> Find Buses
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $connection->close(); ?>