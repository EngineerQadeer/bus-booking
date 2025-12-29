<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit']) && ($_POST['submit'] == "Register")) {
    $BusName = $_POST['x'];
    $source = $_POST['a'];
    $destination = $_POST['b'];
    $date1 = $_POST['c'];
    $time1 = $_POST['d'];
    $meridiem = $_POST['e'];
    $type = $_POST['f'];
    $period = $_POST['g'];
    $Prize = $_POST['h'];
    $total_seat = $_POST['y'];

    // Use prepared statement to prevent SQL injection
    $stmt = $connection->prepare("INSERT INTO bus (BusName, source, destination, date1, time1, meridiem, type, period, Price, seats) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssii", $BusName, $source, $destination, $date1, $time1, $meridiem, $type, $period, $Prize, $total_seat);
    $rs = $stmt->execute();

    if ($rs) {
        echo "<script>alert('Bus Registered Successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New Bus - Admin Dashboard</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        
        .navbar {
            width: 100%;
            max-width: 1200px;
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            margin-bottom: 40px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(100, 150, 200, 0.1);
        }
        
        .navbar a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .navbar a i {
            margin-right: 6px;
        }
        
        .navbar a:hover {
            background-color: #e4f1fe;
            color: #2980b9;
        }
        
        .register-container {
            width: 100%;
            max-width: 550px;
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(100, 150, 200, 0.1);
            border: 1px solid #e6f0fb;
            animation: fadeIn 0.5s ease;
            margin-bottom: 30px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .register-container h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 28px;
            border-bottom: 2px solid #e6f0fb;
            padding-bottom: 12px;
        }
        
        .register-container h1 span {
            color: #3498db;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            flex: 1;
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #3498db;
        }
        
        .input-field {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #fcfdff;
        }
        
        .input-field:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        
        .select-field {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #fcfdff;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%233498db' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: calc(100% - 15px) center;
        }
        
        .radio-group {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }
        
        .radio-group label {
            display: flex;
            align-items: center;
            margin-right: 20px;
            cursor: pointer;
        }
        
        .radio-group input[type="radio"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            accent-color: #3498db;
        }
        
        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #3498db;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="admin_bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a>
        <a href="index.php"><i class="fas fa-home"></i> Main Website</a>
    </div>

    <div class="register-container">
        <h1>Register <span>New Bus</span></h1>
        <form method="post">
            <div class="form-group">
                <label for="busName">Bus Name</label>
                <div class="input-group">
                    <i class="fas fa-bus"></i>
                    <input type="text" id="busName" name="x" class="input-field" placeholder="Enter bus name" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="source">From</label>
                    <div class="input-group">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" id="source" name="a" class="input-field" placeholder="Starting point" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="destination">To</label>
                    <div class="input-group">
                        <i class="fas fa-map-pin"></i>
                        <input type="text" id="destination" name="b" class="input-field" placeholder="Destination" required>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="date">Journey Date</label>
                    <div class="input-group">
                        <i class="fas fa-calendar-alt"></i>
                        <input type="date" id="date" name="c" class="input-field" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="time">Time</label>
                    <div class="input-group">
                        <i class="fas fa-clock"></i>
                        <input type="text" id="time" name="d" class="input-field" placeholder="e.g. 10:30" required>
                    </div>
                    <div class="radio-group">
                        <label><input type="radio" name="e" value="AM" required> AM</label>
                        <label><input type="radio" name="e" value="PM"> PM</label>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="busType">Bus Type</label>
                    <div class="input-group">
                        <i class="fas fa-shuttle-van"></i>
                        <select id="busType" name="f" class="select-field" required>
                            <option value="" disabled selected>Select bus type</option>
                            <option value="Standard">Standard</option>
                            <option value="Luxury">Luxury</option>
                            <option value="Deluxe">Deluxe</option>
        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="busPeriod">Bus Period</label>
                    <div class="input-group">
                        <i class="fas fa-calendar-week"></i>
                        <select id="busPeriod" name="g" class="select-field" required>
                            <option value="" disabled selected>Select frequency</option>
                            <option value="Daily">Daily</option>
                            <option value="Weekly">Weekly</option>
                            <option value="Monthly">Monthly</option>
        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Ticket Price</label>
                    <div class="input-group">
                        <i class="fas fa-dollar-sign"></i>
                        <input type="number" id="price" name="h" class="input-field" placeholder="Price per seat" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="totalSeats">Total Seats</label>
                    <div class="input-group">
                        <i class="fas fa-chair"></i>
                        <input type="number" id="totalSeats" name="y" class="input-field" placeholder="Number of seats" required>
                    </div>
                </div>
            </div>
            
            <button type="submit" name="submit" value="Register" class="submit-btn">Register Bus</button>
    </form>
    </div>
</body>
</html>