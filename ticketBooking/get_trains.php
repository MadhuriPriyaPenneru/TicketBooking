<?php
// Connect to database

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

$conn=mysqli_connect("localhost","root","","ticketBooking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve inputs
$source = $_GET['source'];
$destination = $_GET['destination'];
$date = $_GET['date'];
$travelClass = $_GET['class'];

// Query to fetch trains
$sql = "SELECT * FROM trains WHERE source='$source' AND destination='$destination' AND date='$date' AND class='$travelClass'";
$result = $conn->query($sql);

$trains = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $train = array(
            "train_number" => $row["train_number"],
            "train_name" => $row["train_name"],
            "departure_time" => $row["departure_time"],
            "arrival_time" => $row["arrival_time"],
            "available_seats" => $row["available_seats"]
        );
        array_push($trains, $train);
    }
}

echo json_encode($trains);

$conn->close();
?>
