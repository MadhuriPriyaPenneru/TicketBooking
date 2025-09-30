<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("localhost", "root", "", "ticketBooking");
// Check if Aadhar form is submitted
if (isset($_POST['submit'])) {
    $aadhar = $_POST['aadhar'];

    // Validate Aadhar number (12 digits)
    if (preg_match('/^[0-9]{12}$/', $aadhar)) {
        // Update user's Aadhar number in the database
        $user_id = $_SESSION['username'];
        $update_query = "UPDATE registration SET aadhar = '$aadhar' WHERE username = '$user_id'";
        $update_result = mysqli_query($con, $update_query);

        if ($update_result) {
            echo "Linked to Aadhar successfully";
            header("refresh:5; url=account.php");
        } else {
            echo "Error linking Aadhar: " . mysqli_error($con);
        }
    } else {
        echo "Invalid Aadhar number. Please enter a 12-digit number.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Aadhar</title>
    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            width: 30%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            margin-bottom: 10px;
        }

        input[type="text"] {
            padding: 8px;
            width: 20%;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        button[type="submit"] {
            padding: 10px 20px;
            background-color: #4caf50;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }

        .message {
            text-align: center;
            margin-top: 20px;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Link Aadhar</h2>
        <form action="" method="post">
            <label for="aadhar">Enter Aadhar Number:</label>
            <input type="text" id="aadhar" name="aadhar" required>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>
</html>
