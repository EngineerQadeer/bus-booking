<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to the correct database
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize variables
$error_message = '';

// Ensure the script is running on a web server
if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) 
{
    $Email_Id = mysqli_real_escape_string($connection, $_POST['a']);
    $Password = mysqli_real_escape_string($connection, $_POST['b']);

    // Secure query using prepared statements
    $stmt = $connection->prepare("SELECT * FROM user WHERE Email_Id = ? OR Name = ?");
    $stmt->bind_param("ss", $Email_Id, $Email_Id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Check password - if passwords are hashed, use password_verify()
        if ($Password == $row['Password']) { // Direct comparison for now
            $_SESSION['id'] = $row['id'];
            $_SESSION['user_name'] = $row['Name'];
            $_SESSION['user_email'] = $row['Email_Id'];
            
            // Check if there's a pending booking
            if (isset($_SESSION['redirect_bus_id'])) {
                $bus_id = $_SESSION['redirect_bus_id'];
                unset($_SESSION['redirect_bus_id']); // Clear the session variable
                header('location: booking.php?id=' . $bus_id);
                exit();
            } else {
                header('location: user dashboard.php');
                exit();
            }
        } else {
            $error_message = "Invalid password! Please try again.";
        }
    } else {
        $error_message = "User not found! Please check your email or register.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Easy Journey</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            color: #222;
        }
        
        .navbar {
            width: 100%;
            max-width: 1200px;
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            margin-bottom: 40px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(30, 60, 90, 0.07);
        }
        
        .navbar a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .navbar a:hover {
            background-color: #e0e7ff;
            color: #1e40af;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(30, 60, 90, 0.10);
            border: 1px solid #e5e7eb;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .login-container h1 {
            text-align: center;
            color: #1e293b;
            margin-bottom: 25px;
            font-size: 28px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 12px;
        }
        
        .login-container h1 span {
            color: #2563eb;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e293b;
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
            color: #2563eb;
        }
        
        .input-field {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f8fafc;
            color: #222;
        }
        
        .input-field:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
            outline: none;
        }
        
        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #2563eb;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.10);
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #1e40af;
            box-shadow: 0 6px 12px rgba(37, 99, 235, 0.15);
        }
        
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 15px;
            color: #374151;
        }
        
        .register-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .register-link a:hover {
            color: #1e40af;
            text-decoration: underline;
        }
        
        /* Removed social-login and social-icons CSS */
        .error-message {
            background-color: #ffe8e8;
            color: #e74c3c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            border-left: 4px solid #e74c3c;
        }
    </style>
  </head>
  <body>
    <div class="navbar">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="Admin login.php"><i class="fas fa-users-cog"></i> Admin Login</a>
    </div>

    <div class="login-container">
        <h1>Welcome to <span>Easy Journey</span></h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="text" id="email" name="a" class="input-field" placeholder="Enter your email" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="b" class="input-field" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" name="submit" class="submit-btn">Login</button>
            
            <div class="register-link">
                Don't have an account? <a href="registration.php">Register Now</a>
            </div>
        </form>
        <!-- Removed social-login section -->
    </div>
  </body>
</html>
