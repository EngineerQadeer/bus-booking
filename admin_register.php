<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit']) && ($_POST['submit']=="Register"))
{
	$Username=$_POST['a'];
	$Email_Id=$_POST['b'];
    $Password=$_POST['d'];
	$Phone_Number=$_POST['c'];

    // Check for duplicate username or email in admin table
    $sql1="SELECT * FROM admin WHERE Username='$Username' OR Email_Id='$Email_Id'";
    $rs1=mysqli_query($connection,$sql1);

    if(mysqli_num_rows($rs1)>0)
    {
        echo "<script>alert('Username or Email ID already exists!');</script>";
    }
    else
    {
        $sql="INSERT INTO admin(Username,Email_Id,Password,Phone_Number) VALUES ('$Username' , '$Email_Id' ,'$Password', '$Phone_Number')";
        $rs=mysqli_query($connection,$sql);
        if($rs) {
            echo "<script>alert('Registration successful!'); window.location.href='Admin login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - Easy Journey</title>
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
            display: flex;
            align-items: center;
        }
        
        .navbar a i {
            margin-right: 6px;
        }
        
        .navbar a:hover {
            background-color: #e0e7ff;
            color: #1e40af;
        }
        
        .register-container {
            width: 100%;
            max-width: 450px;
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
        
        .register-container h1 {
            text-align: center;
            color: #1e293b;
            margin-bottom: 25px;
            font-size: 28px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 12px;
        }
        
        .register-container h1 span {
            color: #2563eb;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 20px;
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
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 15px;
            color: #374151;
        }
        
        .login-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .login-link a:hover {
            color: #1e40af;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php"><i class="fas fa-house-user"></i> Home</a>
        <a href="registration.php"><i class="fas fa-user-plus"></i> User Registration</a>
    </div>

    <div class="register-container">
        <h1>Admin <span>Registration</span></h1>
        <form method="post">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="a" class="input-field" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="b" class="input-field" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="d" class="input-field" placeholder="Password" required>
            </div>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="number" name="c" class="input-field" placeholder="Phone Number" required>
            </div>
            <button type="submit" name="submit" value="Register" class="submit-btn">Register</button>
            <div class="login-link">
                Already have an account? <a href="Admin login.php">Login Now</a>
            </div>
        </form>
    </div>
</body>
</html>
