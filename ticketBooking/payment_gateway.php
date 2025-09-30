<?php
session_start();
// Retrieve parameters from URL
$trainNumber = $_GET['train_number'];
$departureTime = $_GET['departure_time'];
$arrivalTime = $_GET['arrival_time'];
$availableSeats = $_GET['available_seats'];
$_SESSION['train_number']=$trainNumber;
$_SESSION['departure_time']=$departureTime;
$_SESSION['arrival_time']=$arrivalTime;
$_SESSION['date']=$_GET['date'];

// Start session


// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Get the username of the user
$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            margin-top: 50px;
        }
        .ticket-details {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>Payment Gateway</h2>

    <div class="ticket-details">
        <h3>Ticket Details</h3>
        <p><strong>Train Number:</strong> <?php echo $trainNumber; ?></p>
        <p><strong>Departure Time:</strong> <?php echo $departureTime; ?></p>
        <p><strong>Arrival Time:</strong> <?php echo $arrivalTime; ?></p>
        <p><strong>Available Seats:</strong> <?php echo $availableSeats; ?></p>
    </div>

    <!-- Add payment form here -->
    <form action="process_payment.php" method="post">
        <!-- Add payment fields and submit button here -->
         <!-- For example: -->
        <label for="card_number">Card Number:</label>
        <input type="text" id="card_number" name="card_number" required><br><br>
        <label for="expiry_date">Expiry Date:</label>
        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" required><br><br>
        <label for="cvv">CVV:</label>
        <input type="text" id="cvv" name="cvv" required><br><br>
        <button type="submit">Pay Now</button>
        
    </form>
</body>
</html>
