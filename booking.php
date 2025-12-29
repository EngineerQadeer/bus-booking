<?php
session_start();

// Database connection
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['id'])) {
    // Store the bus_id in session so we can redirect back after login
    if (isset($_GET['id'])) {
        $_SESSION['redirect_bus_id'] = $_GET['id'];
    }
    echo "<script>alert('Please login to book a bus ticket.'); window.location.href='login.php';</script>";
    exit();
}

// Check if 'book' table exists, if not create it
$tableExistsQuery = "SELECT 1 FROM information_schema.tables WHERE table_schema = 'bus_booking' AND table_name = 'book' LIMIT 1";
$tableExists = mysqli_query($connection, $tableExistsQuery);

if (!$tableExists || mysqli_num_rows($tableExists) == 0) {
    // Table doesn't exist, create it
    $createTableQuery = "
    CREATE TABLE IF NOT EXISTS `book` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `user_id` int(11) NOT NULL,
      `Name` varchar(200) NOT NULL,
      `Email_Id` varchar(200) NOT NULL,
      `Phone_Number` varchar(100) NOT NULL,
      `Address` varchar(255) NOT NULL,
      `BusName` varchar(100) DEFAULT NULL,
      `source` varchar(200) NOT NULL,
      `destination` varchar(200) NOT NULL,
      `date1` varchar(100) NOT NULL,
      `time1` varchar(100) NOT NULL,
      `meridiem` varchar(200) NOT NULL,
      `type` varchar(200) DEFAULT NULL,
      `period` varchar(200) DEFAULT NULL,
      `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    if (!mysqli_query($connection, $createTableQuery)) {
        die("Error creating book table: " . mysqli_error($connection));
    }
}

// Create payment_info table if it doesn't exist
$paymentTableQuery = "CREATE TABLE IF NOT EXISTS `payment_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `account_details` varchar(255) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!mysqli_query($connection, $paymentTableQuery)) {
    die("Error creating payment_info table: " . mysqli_error($connection));
}

// Check if 'id' is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h2 style='color:red;'>Error: Bus ID not provided or invalid.</h2>");
}

$id = intval($_GET['id']); // Convert to integer for safety

// Fetch bus details using prepared statement
$stmt = $connection->prepare("SELECT * FROM bus WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    die("<h2 style='color:red;'>Error: No bus found with this ID.</h2>");
}

$row = $result->fetch_assoc();
$stmt->close();

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Name = $_POST['a'] ?? '';
    $Email_Id = $_POST['b'] ?? '';
    $Phone_Number = $_POST['d'] ?? '';
    $Address = $_POST['c'] ?? '';
    
    // Get payment details
    $payment_method = $_POST['payment_method'] ?? '';
    
    // Get transaction ID based on selected payment method
    $transaction_id = '';
    if ($payment_method == 'easypaisa') {
        $transaction_id = $_POST['easypaisa_transaction_id'] ?? '';
    } elseif ($payment_method == 'jazzcash') {
        $transaction_id = $_POST['jazzcash_transaction_id'] ?? '';
    } elseif ($payment_method == 'bank_transfer') {
        $transaction_id = $_POST['bank_transaction_id'] ?? '';
    } else {
        $transaction_id = ''; // No transaction ID for cash on arrival
    }
    
    $account_details = isset($_POST['account_details']) ? $_POST['account_details'] : '';
    
    // Get price from bus table or set default
    $ticket_price = $row['Prize'] ?? 500; // Default to 500 if not set
    $user_id = $_SESSION['id'];

    // Validate form inputs
    if (empty($Name) || empty($Email_Id) || empty($Phone_Number) || empty($Address) || empty($payment_method)) {
        echo "<script>alert('Please fill in all required fields including payment method.');</script>";
    } elseif (empty($transaction_id) && $payment_method != 'cash_on_arrival') {
        echo "<script>alert('Please enter the transaction ID for your payment.');</script>";
    } else {
        // Check if the user has already booked this bus
        $check_stmt = $connection->prepare("SELECT * FROM book WHERE user_id = ? AND BusName = ? AND date1 = ?");
        $check_stmt->bind_param("iss", $user_id, $row['BusName'], $row['date1']);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            echo "<script>alert('You have already booked this bus for this date.');</script>";
        } else {
            // Start transaction
            $connection->begin_transaction();
            
            try {
                // Insert booking with amount_paid and payment_method
                $insert_stmt = $connection->prepare("INSERT INTO book (user_id, Name, Email_Id, Phone_Number, Address, BusName, source, destination, date1, time1, meridiem, type, period, amount_paid, payment_method)
                                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insert_stmt->bind_param("isssssssssssdss", $user_id, $Name, $Email_Id, $Phone_Number, $Address, 
                                        $row['BusName'], $row['source'], $row['destination'], 
                                        $row['date1'], $row['time1'], $row['meridiem'], 
                                        $row['type'], $row['period'], $ticket_price, $payment_method);
                
                if (!$insert_stmt->execute()) {
                    throw new Exception("Error inserting booking: " . $connection->error);
                }
                $booking_id = $connection->insert_id;
                
                // Insert payment information
                $payment_stmt = $connection->prepare("INSERT INTO payment_info (booking_id, user_id, amount, payment_method, transaction_id, account_details)
                                                   VALUES (?, ?, ?, ?, ?, ?)");
                $payment_stmt->bind_param("iidsss", $booking_id, $user_id, $ticket_price, $payment_method, $transaction_id, $account_details);
                
                if (!$payment_stmt->execute()) {
                    throw new Exception("Error inserting payment info: " . $connection->error);
                }
                
                // Commit transaction
                $connection->commit();
                
                echo "<script>alert('Booking successful! Your payment is being processed.'); window.location.href='my_bookings.php';</script>";
                exit();
                
            } catch (Exception $e) {
                // Rollback transaction on error
                $connection->rollback();
                echo "<script>alert('Error in booking: " . $e->getMessage() . "');</script>";
            }
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking - Easy Journey</title>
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
        .container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1); /* Softer shadow */
            padding: 25px;
            border: 1px solid #e6f0fb;
        }
        .bus-details {
            background-color: #f5faff; /* Even lighter blue */
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #3498db;
            transition: all 0.3s ease;
        }
        .bus-details:hover {
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.1);
        }
        .bus-details h2 {
            color: #2c3e50;
            margin-top: 0;
            font-size: 22px;
            font-weight: 600;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            border-bottom: 1px dashed #e6f0fb;
            padding-bottom: 12px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            width: 120px;
            font-weight: bold;
            color: #3498db; /* Blue color */
        }
        .booking-form {
            margin-top: 25px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e7ff; /* Light blue border */
            border-radius: 6px;
            box-sizing: border-box;
            transition: border 0.3s;
            background-color: #fcfdff;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
            width: 100%;
            margin-top: 10px;
        }
        button:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        .nav-links {
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            background-color: #f5faff;
            padding: 12px 15px;
            border-radius: 8px;
        }
        .nav-links a {
            display: inline-block;
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            padding: 6px 12px;
            border-radius: 6px;
        }
        .nav-links a:hover {
            background-color: #e4f1fe;
            color: #2980b9;
            transform: translateY(-2px);
        }
        
        /* Payment options styles */
        .payment-options {
            margin-top: 30px;
            border-top: 1px solid #e6f0fb;
            padding-top: 25px;
        }
        .payment-options h3 {
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .payment-method {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .payment-details {
            margin-top: 15px;
            padding: 20px;
            background-color: #f5faff;
            border-radius: 8px;
            display: none;
            border-left: 4px solid #3498db;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .payment-method label {
            display: inline-block;
            cursor: pointer;
            padding: 10px 15px;
            background-color: #f5faff;
            border-radius: 6px;
            border: 1px solid #e0e7ff;
            transition: all 0.3s;
            font-weight: 600;
            flex: 1;
            min-width: 100px;
            text-align: center;
        }
        .payment-method label:hover {
            background-color: #e4f1fe;
            transform: translateY(-2px);
            box-shadow: 0 3px 6px rgba(52, 152, 219, 0.1);
        }
        .payment-method input[type="radio"] {
            margin-right: 8px;
        }
        .payment-method input[type="radio"]:checked + label {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }
        .payment-details p {
            margin-bottom: 15px;
            color: #555;
        }
        .payment-details strong {
            color: #2c3e50;
        }
        /* Page title */
        .page-title {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
        }
        .page-title span {
            color: #3498db;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="all bus.php"><i class="fas fa-bus"></i> All Buses</a>
            <a href="user dashboard.php"><i class="fas fa-user"></i> My Dashboard</a>
        </div>
        
        <h1 class="page-title">Book Your <span>Journey</span></h1>
        
        <div class="bus-details">
            <h2>Bus Details</h2>
            <div class="detail-row">
                <div class="detail-label">Bus Name:</div>
                <div><?php echo htmlspecialchars($row['BusName'] ?? 'Not specified'); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">From:</div>
                <div><?php echo htmlspecialchars($row['source']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">To:</div>
                <div><?php echo htmlspecialchars($row['destination']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Date:</div>
                <div><?php echo htmlspecialchars($row['date1']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Time:</div>
                <div><?php echo htmlspecialchars($row['time1'] . ' ' . $row['meridiem']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Type:</div>
                <div><?php echo htmlspecialchars($row['type'] ?? 'Standard'); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Price:</div>
                <div><strong>Rs. <?php echo htmlspecialchars($row['Prize'] ?? '500'); ?></strong></div>
            </div>
        </div>
        
        <h2>Passenger Information</h2>
        <form method="POST" class="booking-form">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="a" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="b" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="d" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="c" required>
            </div>
            
            <div class="payment-options">
                <h3>Select Payment Method</h3>
                
                <div class="payment-method">
                    <input type="radio" id="easypaisa" name="payment_method" value="easypaisa" required onclick="showPaymentDetails('easypaisa')">
                    <label for="easypaisa"><i class="fas fa-mobile-alt"></i> EasyPaisa</label>
                    
                    <input type="radio" id="jazzcash" name="payment_method" value="jazzcash" required onclick="showPaymentDetails('jazzcash')">
                    <label for="jazzcash"><i class="fas fa-wallet"></i> JazzCash</label>
                    
                    <input type="radio" id="bank_transfer" name="payment_method" value="bank_transfer" required onclick="showPaymentDetails('bank_transfer')">
                    <label for="bank_transfer"><i class="fas fa-university"></i> Bank Transfer</label>
                    
                    <input type="radio" id="cash_on_arrival" name="payment_method" value="cash_on_arrival" required onclick="showPaymentDetails('cash_on_arrival')">
                    <label for="cash_on_arrival"><i class="fas fa-money-bill"></i> Cash on Arrival</label>
                </div>
                
                <div id="easypaisa-details" class="payment-details">
                    <p>Please send payment to EasyPaisa account: <strong>03XX-XXXXXXX</strong></p>
                    <div class="form-group">
                        <label for="easypaisa-transaction">EasyPaisa Transaction ID:</label>
                        <input type="text" id="easypaisa-transaction" name="easypaisa_transaction_id" placeholder="Enter transaction ID">
                    </div>
                </div>
                
                <div id="jazzcash-details" class="payment-details">
                    <p>Please send payment to JazzCash account: <strong>03XX-XXXXXXX</strong></p>
                    <div class="form-group">
                        <label for="jazzcash-transaction">JazzCash Transaction ID:</label>
                        <input type="text" id="jazzcash-transaction" name="jazzcash_transaction_id" placeholder="Enter transaction ID">
                    </div>
                </div>
                
                <div id="bank-details" class="payment-details">
                    <p>Please transfer to the following bank account:</p>
                    <p><strong>Bank Name:</strong> MCB Bank</p>
                    <p><strong>Account Title:</strong> Easy Journey</p>
                    <p><strong>Account Number:</strong> XXXXXXXXXXXX</p>
                    <div class="form-group">
                        <label for="bank-reference">Bank Reference Number:</label>
                        <input type="text" id="bank-reference" name="bank_transaction_id" placeholder="Enter reference number">
                    </div>
                    <div class="form-group">
                        <label for="bank-details">Your Bank Details:</label>
                        <input type="text" id="bank-details" name="account_details" placeholder="Enter your bank name and account number">
                    </div>
                </div>
            </div>
            
            <button type="submit"><i class="fas fa-check-circle"></i> Confirm Booking</button>
    </form>
    </div>
    
    <script>
        function showPaymentDetails(method) {
            // Hide all payment details
            document.getElementById('easypaisa-details').style.display = 'none';
            document.getElementById('jazzcash-details').style.display = 'none';
            document.getElementById('bank-details').style.display = 'none';
            
            // Clear all transaction ID fields when switching payment methods
            document.getElementById('easypaisa-transaction').value = '';
            document.getElementById('jazzcash-transaction').value = '';
            document.getElementById('bank-reference').value = '';
            
            // Show the selected payment method details
            if (method === 'easypaisa') {
                document.getElementById('easypaisa-details').style.display = 'block';
            } else if (method === 'jazzcash') {
                document.getElementById('jazzcash-details').style.display = 'block';
            } else if (method === 'bank_transfer') {
                document.getElementById('bank-details').style.display = 'block';
            }
            // No details to show for cash on arrival
        }
    </script>
</body>
</html>
