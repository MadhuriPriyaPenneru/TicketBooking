<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("localhost", "root", "", "ticketBooking");
// Retrieve user information from database
$user_id = $_SESSION['username'];
$query = "SELECT username, dob, nationality, email FROM registration WHERE username = '$user_id'";
$result = mysqli_query($con, $query);

if (!$result) {
    echo "Error fetching user information: " . mysqli_error($con);
    exit();
}

// Fetch user details
$user = mysqli_fetch_assoc($result);
$username = $user['username'];
$dob = $user['dob'];
$country = $user['nationality'];
$email = $user['email'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Include Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-2xl font-bold mb-4">User Profile</h2>
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="mb-2"><strong>Username:</strong> <?php echo $username; ?></p>
            <p class="mb-2"><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
            <p class="mb-2"><strong>Country:</strong> <?php echo $country; ?></p>
            <p class="mb-2"><strong>Email:</strong> <?php echo $email; ?></p>

            <!-- Links to view personal details, link Aadhar, change password, and logout -->
            <div class="mt-4">
                <a href="view_details.php" class="text-blue-600 hover:underline mr-4">View Personal Details</a>
                <a href="link_aadhar.php" class="text-blue-600 hover:underline mr-4">Link Aadhar</a>
                <a href="change_password.php" class="text-blue-600 hover:underline mr-4">Change Password</a>
                <a href="logout.php" class="text-blue-600 hover:underline">Log Out</a>
            </div>
        </div>
    </div>
</body>
</html>
