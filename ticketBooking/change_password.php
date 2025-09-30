<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Establish database connection
$con = mysqli_connect("localhost", "root", "", "ticketBooking");

if (!$con) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit();
}

// Function to safely escape values
function escape($value) {
    global $con;
    return mysqli_real_escape_string($con, $value);
}

// Check if the form is submitted
if (isset($_POST['change_password'])) {
    // Sanitize and validate inputs
    $current_password = escape($_POST['current_password']);
    $new_password = escape($_POST['new_password']);
    $confirm_password = escape($_POST['confirm_password']);

    // Retrieve username
    $username = $_SESSION['username'];

    // Retrieve current password from the database
    $query = "SELECT password FROM registration WHERE username = '$username'";
    $result = mysqli_query($con, $query);

    if (!$result) {
        echo "Error: " . mysqli_error($con);
        exit();
    }

    // Fetch current password
    $row = mysqli_fetch_assoc($result);
    $stored_password = $row['password'];

    // Verify current password
    if (password_verify($current_password, $stored_password)) {
        // Check if new password matches confirm password
        if ($new_password === $confirm_password) {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password in the database
            $update_query = "UPDATE registration SET password = '$hashed_password' WHERE username = '$username'";
            $update_result = mysqli_query($con, $update_query);

            if ($update_result) {
                echo "Password updated successfully.";
            } else {
                echo "Error updating password: " . mysqli_error($con);
            }
        } else {
            echo "New password and confirm password do not match.";
        }
    } else {
        echo "Current password is incorrect.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.1.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4">Change Password</h2>
        <form action="" method="post" class="max-w-md bg-orange-200 shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <div class="mb-4">
                <label for="current_password" class="block text-gray-700 text-sm font-bold mb-2">Current Password:</label>
                <input type="password" id="current_password" name="current_password" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="new_password" class="block text-gray-700 text-sm font-bold mb-2">New Password:</label>
                <input type="password" id="new_password" name="new_password" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="confirm_password" class="block text-gray-700 text-sm font-bold mb-2">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" name="change_password" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Change Password</button>
            </div>
        </form>
    </div>
</body>
</html>
