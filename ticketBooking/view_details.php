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
    <!-- Link to Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.1.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto mt-8 px-4">
        <div class="max-w-md mx-auto bg-pink-200 rounded-lg overflow-hidden shadow-md">
            <div class="p-6">
                <h2 class="text-xl font-semibold mb-2 text-blue-600">User Profile</h2>
                <p class="text-gray-600 mb-2"><strong>Username:</strong> <?php echo $username; ?></p>
                <p class="text-gray-600 mb-2"><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
                <p class="text-gray-600 mb-2"><strong>Country:</strong> <?php echo $country; ?></p>
                <p class="text-gray-600 mb-2"><strong>Email:</strong> <?php echo $email; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
