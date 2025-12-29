<?php
session_start();

// $connection = mysqli_connect("localhost", "root", "", "bus_booking");

// if (!$connection) {
//     die("Connection failed: " . mysqli_connect_error());
// }

if (isset($_POST['submit']) && $_POST['submit'] == "send") {
    $Email = $_POST['Email'];
    $Message = $_POST['Message'];

    // Check if email already exists
    $sql1 = "SELECT * FROM feedback WHERE Email = ?";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("s", $Email);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    if ($result1->num_rows > 0) {
        // Handle duplicate email (e.g., display a message)
        echo "Email already exists";
    } else {
        // Insert new feedback
        $sql = "INSERT INTO feedback (Email, Message) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $Email, $Message);

        if ($stmt->execute()) {
            echo "Feedback submitted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $stmt1->close();
}

// mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Easy Journey</title>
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
        
        header {
            background-color: white;
            padding: 30px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 50px;
            position: relative;
        }
        
        .title {
            font-size: 28px;
            color: #3498db;
            text-align: center;
            margin-bottom: 20px;
            animation: fadeInDown 0.8s ease;
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .main {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .main a {
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            color: #3498db;
            background-color: #f0f7ff;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .main a:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);
        }
        
        .main a i {
            margin-right: 8px;
        }
        
        .contact-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .contact-info {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            animation: fadeIn 1s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .contact-info h1 {
            color: #3498db;
            font-size: 22px;
            margin-bottom: 15px;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 10px;
        }
        
        .contact-info p {
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }
        
        .map-container {
            width: 100%;
            height: 300px;
            position: relative;
            margin: 50px auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        .feedback-form {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            animation: fadeIn 1s ease;
            animation-delay: 0.3s;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        .feedback-form h2 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .feedback-form p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }
        
        .input-field, .textarea-field {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-size: 15px;
            background-color: #fcfdff;
            transition: all 0.3s;
        }
        
        .input-field:focus, .textarea-field:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        
        .textarea-field {
            resize: none;
            height: 120px;
        }
        
        .submit-btn {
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
        
        .submit-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }
        
        .small-text {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 15px;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }
        
        .social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f0f7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            transition: all 0.3s;
            font-size: 18px;
        }
        
        .social-icons a:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(52, 152, 219, 0.2);
        }
        
        @media (max-width: 768px) {
            .contact-container {
                flex-direction: column;
            }
            
            .map-container {
                height: 250px;
            }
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
            </div>
    </header>

    <div class="contact-container">
        <div class="contact-info">
            <h1><i class="fas fa-envelope"></i> Mail-Id</h1>
            <p>
                Muqaddas Tufail: muqaddastufail@gmail.com<br>
                Faiqa: faiqa@gmail.com
            </p>
            
            <h1><i class="fas fa-phone"></i> Phone Number</h1>
            <p>
                Muqaddas Tufail: +92-303-2554632
            </p>
            
            <h1><i class="fas fa-map-marker-alt"></i> Location</h1>
            <p>
                Country: Pakistan<br>
                State: Punjab<br>
                District: Bahawalnagar<br>
                Dunga Bunga<br>
                        Post Office no#: 62110
                    </p>
            </div>

        <div class="feedback-form">
            <h2>Send Us Feedback</h2>
            <p>We'd love to hear about your experience with Easy Journey</p>
            
            <form method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="Email" class="input-field" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="Message" class="textarea-field" placeholder="Type your message here..." required></textarea>
                </div>
                
                <button type="submit" name="submit" value="send" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Feedback
                </button>
                
                <p class="small-text">Pakistan's largest online bus ticketing platform. Trusted by over 1 million Pakistanis.</p>
            </form>
        </div>
            </div>

    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d27711.855889842172!2d73.22001530646844!3d29.749234514510547!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1733803318775!5m2!1sen!2s"></iframe>
                        </div>

    <div class="contact-container" style="margin-bottom: 50px;">
        <div class="feedback-form" style="width: 100%; text-align: center;">
            <h2>Connect With Us</h2>
            <p>Bahawalnagar, Tahir Coach Adda, Bhawli Chowk</p>
            
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
</body>

</html>