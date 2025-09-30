

<?php
// Retrieve payment details from POST
session_start();
$cardNumber = $_POST['card_number'];
$expiryDate = $_POST['expiry_date'];
$cvv = $_POST['cvv'];

// Validate payment details (you should implement more thorough validation)
if (empty($cardNumber) || empty($expiryDate) || empty($cvv)) {
    // If any required field is empty, redirect back to payment page with an error
    header("Location: payment_gateway.php?error=missing_fields");
    exit();
}

$con = mysqli_connect("localhost", "root", "", "ticketBooking");
if ($con) {
    $trainNumber = $_SESSION['train_number'];
    $departureTime = $_SESSION['departure_time'];
    $arrivalTime = $_SESSION['arrival_time'];
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown';
    $jd=$_SESSION['date'];
    date_default_timezone_set('Asia/Kolkata');
    $currentDateTime = date('Y-m-d');

    // Insert ticket information into ticketinfo table
    $q = "INSERT INTO ticketinfo (username, train_number, arrival_time, departure_time, date_of_booking,journey_date) 
          VALUES ('$username', '$trainNumber', '$arrivalTime', '$departureTime', '$currentDateTime','$jd')";
    $res = mysqli_query($con, $q);

    if (!$res) {
        // If there's an error in inserting ticket information, redirect back to payment page with an error
        header("Location: payment_gateway.php?error=ticket_insertion_failed");
        exit();
    }

    // Get the auto-generated ticket_id
    $ticketId = mysqli_insert_id($con);

    // Update available seats in the trains table
    $query = "UPDATE trains SET available_seats = available_seats-1 WHERE train_number = '$trainNumber' and date='$jd'";
    $result = mysqli_query($con, $query);
    if (!$result) {
        // If there's an error in updating available seats, delete the previously inserted ticket info and redirect back to payment page with an error
        mysqli_query($con, "DELETE FROM ticketinfo WHERE ticket_id = '$ticketId'");
        header("Location: payment_gateway.php?error=seat_update_failed");
        exit();
    }
}
?>
<!--  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing</title>
    <style>
        /* Styles */
        <>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            margin-top: 50px;
        }
        .loader {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            -webkit-animation: spin 2s linear infinite; /* Safari */
            animation: spin 2s linear infinite;
            margin: 0 auto;
            margin-top: 20px;
        }

        /* Safari */
        @-webkit-keyframes spin {
            0% { -webkit-transform: rotate(0deg); }
            100% { -webkit-transform: rotate(360deg); }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .success-message {
            margin-top: 20px;
            color: green;
        }
    
    </style>
</head>
<body>
    <h2>Payment Processing</h2>
    <div class="loader"></div>

    <script>
        setTimeout(function() {
            document.querySelector('.loader').style.display = 'none'; // Hide loader
            document.querySelector('.success-message').style.display = 'block'; // Show success message
        }, 10000); // 10 seconds
    </script>

    <div class="success-message" style="display: none;">
        <p>Amount of 890 INR deducted from <?php echo $username; ?>'s account.</p>
        <p>Your ticket has been booked successfully.</p>
        
        <a href="generate_pdf.php?ticket_id=<?php echo $ticketId; ?>">DOWNLOAD PDF</a>
    </div>
    --> 
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            margin-top: 50px;
        }
        .loader {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            -webkit-animation: spin 2s linear infinite; /* Safari */
            animation: spin 2s linear infinite;
            margin: 0 auto;
            margin-top: 20px;
        }

        /* Safari */
        @-webkit-keyframes spin {
            0% { -webkit-transform: rotate(0deg); }
            100% { -webkit-transform: rotate(360deg); }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .success-message {
            margin-top: 20px;
            color: green;
        }
    </style>
</head>
<body>
    <h2>Payment Processing</h2>
    <div class="loader"></div>

    <script>
        // Wait for 10 seconds before showing payment success message
        setTimeout(function() {
            // Hide the loader
            document.querySelector('.loader').style.display = 'none';
            // Show the payment success message
            document.querySelector('.success-message').style.display = 'block';
        }, 10000); // 10 seconds
    </script>

    <?php
    header("refresh:10; url=payment_success.php?ticket_id=$ticketId&username=$username");
    exit();
    ?>
</body>
