<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}
?>
<h2>booking ticket</h2>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Railways Ticket Booking</title>
    <style>body {
    font-family: Arial, sans-serif;
}

h1 {
    text-align: center;
}

form {
    width: 300px;
    margin: 0 auto;
}

input[type="text"], input[type="date"], select {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}

button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
}

button:hover {
    opacity: 0.8;
}

#trainList {
    margin-top: 20px;
}
</style>
</head>
<body>
    <h1>Indian Railways Ticket Booking</h1>
    <form id="bookingForm">
        <label for="source">Source Station:</label>
        <input type="text" id="source" name="source" required><br><br>
        
        <label for="destination">Destination Station:</label>
        <input type="text" id="destination" name="destination" required><br><br>
        
        <label for="date">Departure Date:</label>
        <input type="date" id="date" name="date" required><br><br>
        
        <label for="class">Class:</label>
        <select id="class" name="class">
            <option value="SL">Sleeper Class</option>
            <option value="1A">First Class AC</option>
            <option value="2A">Second Class AC</option>
            <!-- Add more options as needed -->
        </select><br><br>
        
        <button type="submit">Search Trains</button>
    </form>
    
    <div id="trainList"></div>

    <!-- JavaScript to interact with the API -->
    <script src="scriptbookticket.js"></script>
</body>
</html>
