<?php
// Database connection
$connection = mysqli_connect("localhost", "root", "", "bus_booking");

if (!$connection) {
    die(json_encode([])); // Return empty array on connection error
}

// Get unique source and destination cities
$query = "SELECT DISTINCT source AS city FROM bus 
          UNION 
          SELECT DISTINCT destination AS city FROM bus
          ORDER BY city";

$result = mysqli_query($connection, $query);

if (!$result) {
    die(json_encode([])); // Return empty array on query error
}

$cities = [];
while ($row = mysqli_fetch_assoc($result)) {
    if (!empty($row['city'])) {
        $cities[] = $row['city'];
    }
}

// Set proper JSON header
header('Content-Type: application/json');

// Return the cities as JSON
echo json_encode($cities);

// Close the connection
mysqli_close($connection);
?> 