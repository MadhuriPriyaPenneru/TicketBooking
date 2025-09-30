<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ticketBooking");
if ($con) {
    $username = $_SESSION['username'];
    $query = "SELECT * FROM ticketinfo WHERE username = '$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) >= 1) {
        echo "<h1>Your bookings</h1>";
        echo "<table class='booking-table'>";
        echo "<tr><th>Train Number</th><th>Arrival Time</th><th>Departure Time</th><th>Date of Booking</th></tr>";

        while ($r = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $r['train_number'] . "</td>";
            echo "<td>" . $r['arrival_time'] . "</td>";
            echo "<td>" . $r['departure_time'] . "</td>";
            echo "<td>" . $r['date_of_booking'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<center><h2>No bookings</h2></center>";
    }
}
?>

<style>
    .booking-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .booking-table th, .booking-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    .booking-table th {
        background-color: #f2f2f2;
    }

    .booking-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .booking-table tr:hover {
        background-color: #ddd;
    }
</style>
