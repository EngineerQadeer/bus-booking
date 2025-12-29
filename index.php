<?php 
session_start();

$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Journey - Bus Booking System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js" charset="utf-8"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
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
        
        header {
            position: relative;
            width: 100%;
            height: 70vh;
            background-image: linear-gradient(135deg, rgba(37, 99, 235, 0.8) 0%, rgba(100, 181, 246, 0.8) 100%), url('image/bus02.jpg');
            background-size: cover;
            background-position: center;
            text-align: center;
            padding-top: 20px;
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .title {
            padding: 10px;
            font-size: 26px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            animation: fadeInDown 0.8s ease;
        }
        
        .title1, .title2, .title3, .title4 {
            margin: 10px 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.8s ease;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        .title1 { animation-delay: 0.2s; }
        .title2 { animation-delay: 0.4s; }
        .title3 { animation-delay: 0.6s; }
        .title4 { animation-delay: 0.8s; }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .main {
            padding: 15px;
            margin-top: 20px;
        }
        
        .main ul {
            display: flex;
            justify-content: center;
            list-style: none;
            animation: fadeIn 1s ease;
            animation-delay: 1s;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        .main ul li {
            margin: 0 20px;
        }
        
        .main ul li a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
        }
        
        .main ul li a:hover {
            background-color: #e0e7ff;
            color: #1e40af;
            transform: translateY(-3px);
        }
        
        .search {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1000px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            flex-wrap: wrap;
            animation: fadeIn 1s ease;
            animation-delay: 1.2s;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .from input, .to input, .date-field input {
            padding: 12px 15px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            width: 180px;
            font-size: 15px;
            margin: 0 10px;
            background-color: #fcfdff;
            transition: all 0.3s;
        }
        
        .from input:focus, .to input:focus, .date-field input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        
        .ui-datepicker {
            font-size: 14px;
            background-color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 10px;
        }
        
        .ui-datepicker-header {
            background: #3498db;
            color: white;
            border-radius: 6px 6px 0 0;
        }
        
        .ui-datepicker th {
            color: #3498db;
        }
        
        .ui-datepicker td a {
            text-align: center;
        }
        
        .ui-datepicker td a.ui-state-active {
            background: #3498db;
            color: white;
        }
        
        .ui-autocomplete {
            max-height: 200px;
            overflow-y: auto;
            overflow-x: hidden;
            font-size: 14px;
            background: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 5px;
        }
        
        .ui-autocomplete .ui-menu-item {
            padding: 5px 10px;
            border-radius: 4px;
        }
        
        .ui-autocomplete .ui-menu-item:hover {
            background: #f0f7ff;
            color: #3498db;
        }
        
        .search section input {
            padding: 12px 25px;
            background-color: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0 10px;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        
        .search section input:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        
        .search a {
            margin: 0 10px;
            display: inline-block;
            padding: 12px 20px;
            background-color: #22c55e;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(46, 204, 113, 0.2);
        }
        
        .search a:hover {
            background-color: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(46, 204, 113, 0.3);
        }
        
        .table {
            margin-top: 100px;
            padding: 20px;
            margin-bottom: 50px;
        }
        
        .table table {
            width: 100%;
            max-width: 1000px;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table table th, .table table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .table table th {
            background-color: #2563eb;
            color: #fff;
            font-weight: 600;
        }
        
        .table table tr:hover {
            background-color: #e0e7ff;
        }
        
        .table table tr:last-child td {
            border-bottom: none;
        }
        
        .menu-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            z-index: 100;
            transition: all 0.3s;
            background: rgba(37, 99, 235, 0.7);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .menu-btn:hover {
            background: rgba(37, 99, 235, 1);
            transform: scale(1.1);
        }
        
        .side-bar {
            position: fixed;
            top: 0;
            right: -350px;
            width: 300px;
            height: 100vh;
            background-color: #fff;
            z-index: 999;
            transition: all 0.3s ease;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }
        
        .side-bar.active {
            right: 0;
        }
        
        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #2563eb;
            font-size: 24px;
            cursor: pointer;
        }
        
        .menu {
            margin-top: 60px;
            padding: 20px;
        }
        
        .item {
            margin-bottom: 15px;
        }
        
        .item a, .sub-btn {
            display: block;
            padding: 12px 15px;
            color: #222;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            position: relative;
            font-weight: 500;
        }
        
        .item a:hover, .sub-btn:hover {
            background-color: #e0e7ff;
            color: #2563eb;
        }
        
        .item a i, .sub-btn i {
            margin-right: 10px;
        }
        
        .sub-btn .dropdown {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            transition: transform 0.3s;
        }
        
        .sub-btn .dropdown.rotate {
            transform: translateY(-50%) rotate(90deg);
        }
        
        .sub-menu {
            display: none;
            padding-left: 20px;
        }
        
        .sub-menu a {
            padding: 10px 15px;
            margin: 5px 0;
            color: #374151;
            font-size: 14px;
        }
        
        .sub-menu a:hover {
            color: #2563eb;
        }
        
        @media (max-width: 768px) {
            .main ul {
                flex-direction: column;
                align-items: center;
            }
            
            .main ul li {
                margin: 10px 0;
            }
            
            .search {
                flex-direction: column;
                padding: 15px;
            }
            
            .from, .to, .date-field, .search section {
                width: 100%;
                margin: 5px 0;
            }
            
            .from input, .to input, .date-field input {
                width: 100%;
                margin: 5px 0;
            }
            
            .search section input, .search a {
                width: 100%;
                margin: 5px 0;
            }
            
            .table {
                margin-top: 150px;
                overflow-x: auto;
            }
        }
        
        footer {
            background: #fff;
            color: #222;
        }
        
        .main-content h2, .main-content .text, .main-content p {
            color: #1e293b !important;
        }
        
        .main-content a, .main-content span {
            color: #2563eb !important;
        }
        
        .main-content a:hover {
            color: #1e40af !important;
        }
        
        .bottom {
            color: #374151;
        }
    </style>
</head>
<body>
<header>
    <div class="title">
        <h1>Easy Journey</h1>
    </div>
    <div class="title1">
        <h1>STOP LOOKING</h1>
    </div>
    <div class="title2">
        <h1>START TRACKING!</h1>
    </div>
    <div class="title3">
        <h1>Pakistan's largest online bus ticketing platform.</h1>
    </div>
    <div class="title4">
        <h1>trusted by over 1 million Pakistanis.</h1>
    </div>

    <div class="menu-btn">
        <i class="fas fa-bars"></i>
    </div>
    <div class="side-bar">
        <div class="close-btn">
            <i class="fas fa-times"></i>
        </div>
        <div class="menu">
            <div class="item"><a href="user dashboard.php"><i class="fas fa-desktop"></i>Dashboard</a></div>
            <div class="item">
                <a class="sub-btn"><i class="fas fa-table"></i>Bus List<i class="fas fa-angle-right dropdown"></i></a>
                <div class="sub-menu">
                    <a href="all bus.php?period=Daily" class="sub-item">Daily</a>
                    <a href="all bus.php?period=Weekly" class="sub-item">Weekly</a>
                    <a href="all bus.php?period=Monthly" class="sub-item">Monthly</a>
                </div>
            </div>
            <div class="item"><a href="login.php"><i class="fas fa-th"></i>Login</a></div>
            <div class="item">
                <a class="sub-btn"><i class="fas fa-cogs"></i>Settings<i class="fas fa-angle-right dropdown"></i></a>
                <div class="sub-menu">
                    <a href="#" class="sub-item">Profile</a>
                    <a href="my_bookings.php" class="sub-item">My Booking</a>
                </div>
            </div>
            <div class="item"><a href="aboutus.php"><i class="fas fa-info-circle"></i>About</a></div>
        </div>
    </div>

    <script type="text/javascript">
    $(document).ready(function () {
        $('.sub-btn').click(function () {
            $(this).next('.sub-menu').slideToggle();
            $(this).find('.dropdown').toggleClass('rotate');
        });

        $('.menu-btn').click(function () {
            $('.side-bar').addClass('active');
            $('.menu-btn').css("visibility", "hidden");
        });

        $('.close-btn').click(function () {
            $('.side-bar').removeClass('active');
            $('.menu-btn').css("visibility", "visible");
        });
        
        // Get available cities from the database for autocomplete
        $.ajax({
            url: 'get_cities.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                // If AJAX fails, use some default cities
                if (!data || data.length === 0) {
                    data = [
                        "Bahawalnagar", "Lahore", "Islamabad", "Multan", 
                        "Karachi", "Bahawalpur", "Chishtian", "Faisalabad"
                    ];
                }
                
                // Initialize autocomplete for From and To fields
                $("#from, #to").autocomplete({
                    source: data,
                    minLength: 1
                });
            },
            error: function() {
                // Fallback to default cities on error
                var defaultCities = [
                    "Bahawalnagar", "Lahore", "Islamabad", "Multan", 
                    "Karachi", "Bahawalpur", "Chishtian", "Faisalabad"
                ];
                
                $("#from, #to").autocomplete({
                    source: defaultCities,
                    minLength: 1
                });
            }
        });
        
        // Initialize the datepicker
        $("#datepicker").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: 0, // Prevents selecting dates before today
            changeMonth: true,
            changeYear: true
        });
    });
    </script>

    <div class="main">
        <div class="logo" style="text-align:center; margin-bottom:10px;">
            <img src="logo/logo.png" alt="Easy Journey Logo" style="max-width:180px; height:auto; display:inline-block;">
        </div>
        <ul>
            <li><a href="#"><i class="fas fa-house-user"></i> Home</a></li>
            <li><a href="services.php"><i class="fab fa-servicestack"></i> Services</a></li>
            <li><a href="aboutus.php"><i class="far fa-address-card"></i> About Us</a></li>
            <li><a href="contactus.php"><i class="far fa-address-book"></i> Contact</a></li>
            <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
        </ul>

        <form method="post">
            <div class="search">
                <div class="from">
                    <li><input type="text" name="from" id="from" placeholder="From" required></li>
                </div>
                <div class="to">
                    <li><input type="text" name="to" id="to" placeholder="To" required></li>
                </div>
                <div class="date-field">
                    <li><input type="text" name="journey_date" id="datepicker" placeholder="Journey Date" required readonly></li>
                </div>
                <section>
                    <input type="submit" name="submit" value="SEARCH" />
                </section>
                <a href="all bus.php"><i class="fas fa-bus"></i> All Buses</a>
            </div>
        </form>

        <center>
            <div class="table">
                <table border="0" style="width:100%; max-width:1000px; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 5px 15px rgba(30,60,90,0.07); margin:0 auto;">
                    <tr>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Bus Name</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">From</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">To</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Date</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Time</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Meridiem</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Type</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Period</th>
                        <th style="background:#2563eb; color:#fff; font-weight:600; padding:15px; text-align:left;">Price</th>
                    </tr>
                    <?php 
                    if (isset($_POST['submit']) && $_POST['submit'] == 'SEARCH') {
                        $source = trim(strtolower($_POST['from']));
                        $destination = trim(strtolower($_POST['to']));
                        $journey_date = isset($_POST['journey_date']) ? $_POST['journey_date'] : '';
                        
                        // Base query (case-insensitive, trimmed)
                        $query = "SELECT * FROM bus WHERE LOWER(TRIM(source)) = ? AND LOWER(TRIM(destination)) = ?";
                        $types = "ss";
                        $params = [$source, $destination];
                        
                        // If user provided a journey date, show only buses for that date
                        if (!empty($journey_date)) {
                            $query .= " AND date1 = ?";
                            $types .= "s";
                            $params[] = $journey_date;
                        } else {
                            // If no date is provided, show all future buses for the route
                            $query .= " AND date1 >= CURDATE()";
                        }
                        
                        $stmt = $connection->prepare($query);
                        $stmt->bind_param($types, ...$params);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr style='border-bottom:1px solid #e5e7eb;'>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['BusName'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['source'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['destination'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['date1'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['time1'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['meridiem'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['type'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['period'])."</td>
                                    <td style='padding:15px; color:#222;'>".htmlspecialchars($row['Price'])."</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9' style='padding:15px; color:#e74c3c; text-align:center;'>No buses found for the specified route.</td></tr>";
                        }
                        $stmt->close();
                    }
                    mysqli_close($connection);
                    ?>
                </table>
            </div>
        </center>

        <!-- Footer part -->
        <footer>
            <div class="main-content">
                <!-- Removed About us, Address, and Contact us sections -->
            </div>
            <div class="bottom">
                <center>
                    <span class="credit">Created By <a href="#">Govt. Graduate College Bahawalnagar</a> | </span>
                    <span class="far fa-copyright"></span><span> 2024 All rights reserved.</span>
                </center>
            </div>
        </footer>
        <!-- End footer -->
    </div>
</header>
</body>
</html>
