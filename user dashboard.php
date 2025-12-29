<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = $_SESSION['id'];
$user_email = $_SESSION['user_email'] ?? '';

// Get user's bookings - using the book table, not book_table
$query = "SELECT * FROM book 
          WHERE Email_Id = ? 
          ORDER BY booking_date DESC";

$stmt = $connection->prepare($query);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Easy Journey</title>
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
        
        /* Header styles */
        header {
            background-color: white;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-radius: 0 0 12px 12px;
            animation: fadeInDown 0.8s ease;
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Navigation styles */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #3498db;
            text-decoration: none;
        }
        
        .nav-brand svg {
            width: 40px;
            height: 40px;
            fill: none;
            stroke: currentColor;
        }
        
        .nav-brand span {
            font-weight: 600;
            font-size: 20px;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .nav-links a {
            color: #555;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .nav-links a:hover {
            background-color: #f0f7ff;
            color: #3498db;
        }
        
        /* Dropdown styles */
        .dropdown {
            position: relative;
        }
        
        .dropdown > a {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .dropdown-content {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 180px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 8px 0;
            z-index: 10;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s;
        }
        
        .dropdown:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-content a {
            display: block;
            padding: 10px 20px;
            color: #555;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .dropdown-content a:hover {
            background-color: #f0f7ff;
            color: #3498db;
            padding-left: 25px;
        }
        
        /* Logout button */
        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #f0f7ff;
            color: #3498db;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .logout-btn:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);
        }
        
        .logout-btn svg {
            width: 16px;
            height: 16px;
        }
        
        /* Booking history styles */
        .booking-history {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
            animation: fadeIn 1s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .booking-history h2 {
            background-color: #3498db;
            background-image: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 20px;
            margin: 0;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .booking-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .booking-table th, .booking-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .booking-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #555;
        }
        
        .booking-table tr:hover {
            background-color: #f0f7ff;
        }
        
        .booking-table tr:last-child td {
            border-bottom: none;
        }
        
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .view-details {
            display: inline-block;
            padding: 8px 15px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            transition: all 0.3s;
        }
        
        .view-details:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .no-bookings {
            padding: 30px;
            text-align: center;
            color: #7f8c8d;
        }
        
        .no-bookings a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        
        .no-bookings a:hover {
            text-decoration: underline;
        }
        
        /* Contact form */
        .contact-form {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            animation: fadeIn 1s ease;
            animation-delay: 0.3s;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        .contact-form h1 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 24px;
            text-align: center;
        }
        
        .contact-form p {
            color: #7f8c8d;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            flex: 1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-size: 15px;
            background-color: #fcfdff;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        
        textarea.form-control {
            resize: none;
            height: 120px;
        }
        
        .btn-primary {
            display: inline-block;
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-links {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .booking-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <a href="#" class="nav-brand">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2" class="w-10 h-10 text-white p-2 bg-indigo-500 rounded-full"
                    viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                </svg>
                    <span>User Dashboard</span>
                </a>
                
                <div class="nav-links">
                    <a href="all bus.php">Booking Ticket</a>
                    <a href="busdetails.php">Bus Timetable</a>
                    <a href="my_bookings.php">My Bookings</a>
                    <div class="dropdown">
                        <a href="#"><b>Services</b> <i class="fas fa-chevron-down" style="font-size: 10px;"></i></a>
                        <div class="dropdown-content">
                            <a href="services.php?service=medical">Medical Support</a>
                            <a href="services.php?service=safety">Safety</a>
                        </div>
                    </div>
                </div>
                
                <a href="logout.php" class="logout-btn">
                    Logout
                <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    class="w-4 h-4 ml-1" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"></path>
                </svg>
                </a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <!-- Booking History Section -->
        <div class="booking-history">
            <h2><i class="fas fa-history"></i> Your Recent Bookings</h2>
            
            <?php if ($bookings->num_rows > 0): ?>
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>Bus Name</th>
                            <th>Route</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($booking = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['BusName'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($booking['source']) ?> to <?= htmlspecialchars($booking['destination']) ?></td>
                                <td><?= htmlspecialchars($booking['date1']) ?></td>
                                <td><?= htmlspecialchars($booking['time1']) ?> <?= htmlspecialchars($booking['meridiem']) ?></td>
                                <td>
                                    <span class="status status-pending">Pending</span>
                                </td>
                                <td>
                                    <a href="my_bookings.php" class="view-details">View Details</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-bookings">
                    <p>You don't have any bookings yet. <a href="all bus.php">Book a bus ticket now</a>.</p>
            </div>
            <?php endif; ?>
                        </div>
        
        <div class="contact-form">
            <h1>Contact Us</h1>
            <p>Have questions or feedback? We'd love to hear from you!</p>
            
            <form>
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Your email">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Your message"></textarea>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
            </div>
            </form>
        </div>
    </div>
    
    <?php
    // Close database connection
    mysqli_close($connection);
    ?>
</body>

</html>