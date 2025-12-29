<?php
// Database connection
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user_id column exists in the book table
$columnExistsQuery = "SELECT COLUMN_NAME 
                     FROM INFORMATION_SCHEMA.COLUMNS 
                     WHERE TABLE_SCHEMA = 'bus_booking' 
                     AND TABLE_NAME = 'book' 
                     AND COLUMN_NAME = 'user_id'";
                     
$columnExists = mysqli_query($connection, $columnExistsQuery);

if (!$columnExists || mysqli_num_rows($columnExists) == 0) {
    // Column doesn't exist, add it
    $alterTableQuery = "ALTER TABLE book ADD COLUMN user_id INT(11) NOT NULL AFTER id";
    
    if (mysqli_query($connection, $alterTableQuery)) {
        echo "Successfully added user_id column to book table.<br>";
        
        // Now update existing records with user IDs based on email
        $updateQuery = "UPDATE book b 
                       JOIN user u ON b.Email_Id = u.Email_Id
                       SET b.user_id = u.id";
                       
        if (mysqli_query($connection, $updateQuery)) {
            echo "Successfully updated existing bookings with user IDs.";
        } else {
            echo "Error updating existing bookings: " . mysqli_error($connection);
        }
    } else {
        echo "Error adding user_id column: " . mysqli_error($connection);
    }
} else {
    echo "The user_id column already exists in the book table.";
}

$connection->close();
echo "<br><br><a href='my_bookings.php'>Go to My Bookings</a>";
?> 