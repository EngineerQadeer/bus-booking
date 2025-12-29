<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid booking ID.");
}
$booking_id = intval($_GET['id']);

// Fetch booking details
$stmt = $connection->prepare("SELECT * FROM book WHERE id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();
$connection->close();

if (!$booking) {
    die("Booking not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        body { background: #f4f6fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(100,150,200,0.1); padding: 30px; }
        h1 { color: #2563eb; margin-bottom: 25px; }
        .detail { margin-bottom: 15px; }
        .label { font-weight: bold; color: #222; width: 140px; display: inline-block; }
        .value { color: #2563eb; }
        .back-link { display: inline-block; margin-top: 25px; color: #2563eb; text-decoration: none; font-weight: 600; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-ticket-alt"></i> Booking Details</h1>
        <div class="detail"><span class="label">Booking ID:</span> <span class="value"><?php echo $booking['id']; ?></span></div>
        <div class="detail"><span class="label">Passenger Name:</span> <span class="value"><?php echo htmlspecialchars($booking['Name']); ?></span></div>
        <div class="detail"><span class="label">Email:</span> <span class="value"><?php echo htmlspecialchars($booking['Email_Id']); ?></span></div>
        <div class="detail"><span class="label">Phone:</span> <span class="value"><?php echo htmlspecialchars($booking['Phone_Number']); ?></span></div>
        <div class="detail"><span class="label">Bus Name:</span> <span class="value"><?php echo htmlspecialchars($booking['BusName']); ?></span></div>
        <div class="detail"><span class="label">Source:</span> <span class="value"><?php echo htmlspecialchars($booking['source']); ?></span></div>
        <div class="detail"><span class="label">Destination:</span> <span class="value"><?php echo htmlspecialchars($booking['destination']); ?></span></div>
        <div class="detail"><span class="label">Journey Date:</span> <span class="value"><?php echo htmlspecialchars($booking['date1']); ?></span></div>
        <div class="detail"><span class="label">Time:</span> <span class="value"><?php echo htmlspecialchars($booking['time1'] . ' ' . $booking['meridiem']); ?></span></div>
        <div class="detail"><span class="label">Type:</span> <span class="value"><?php echo htmlspecialchars($booking['type']); ?></span></div>
        <div class="detail"><span class="label">Amount Paid:</span> <span class="value">Rs. <?php echo isset($booking['amount_paid']) ? number_format($booking['amount_paid']) : 'N/A'; ?></span></div>
        <div class="detail"><span class="label">Payment Method:</span> <span class="value"><?php echo isset($booking['payment_method']) ? htmlspecialchars($booking['payment_method']) : 'N/A'; ?></span></div>
        <a href="javascript:history.back()" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</body>
</html>
