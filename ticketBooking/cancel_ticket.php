<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ticketBooking");
if ($con) {
    $username = $_SESSION['username'];
    $query = "SELECT ticket_id, train_number, arrival_time, departure_time, date_of_booking FROM ticketinfo WHERE username = '$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) >= 1) {
        echo "<h1>Your bookings</h1>";
        echo "<table class='booking-table'>";
        echo "<tr><th>Ticket ID</th><th>Train Number</th><th>Arrival Time</th><th>Departure Time</th><th>Date of Booking</th><th>Action</th></tr>";

        while ($r = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $r['ticket_id'] . "</td>";
            echo "<td>" . $r['train_number'] . "</td>";
            echo "<td>" . $r['arrival_time'] . "</td>";
            echo "<td>" . $r['departure_time'] . "</td>";
            echo "<td>" . $r['date_of_booking'] . "</td>";
            
            // Check if the booking date is in the past
            $bookingDate = strtotime($r['date_of_booking']);
            $currentDate = strtotime(date('Y-m-d'));
            if ($bookingDate < $currentDate) {
                echo "<td><form method='post'><button type='submit' name='review' value='" . $r['ticket_id'] . "'>Review</button></form></td>";
            } else {
                echo "<td><form method='post'><button type='submit' name='cancel' value='" . $r['ticket_id'] . "'>Cancel</button></form></td>";
            }
            echo "</tr>";
        }

        echo "</table>";

        // Review or Cancel ticket when button is clicked
        if (isset($_POST['review'])) {
            $ticketId = $_POST['review'];
            // Redirect to review page with ticket ID
            header("Location: bookings.php?ticket_id=$ticketId");
            exit();
        }
        
        if (isset($_POST['cancel'])) {
            $ticketId = $_POST['cancel'];
            $updateQuery = "UPDATE trains SET available_seats = available_seats + 1 WHERE train_number IN (SELECT train_number FROM ticketinfo WHERE ticket_id = $ticketId)";
          //  $a=mysqli_query($con, $deleteQuery);
            $deleteQuery = "DELETE FROM ticketinfo WHERE ticket_id=$ticketId";
           // $updateQuery = "UPDATE trains SET available_seats = available_seats + 1 WHERE train_number IN (SELECT train_number FROM ticketinfo WHERE ticket_id = $ticketId)";
           $b=mysqli_query($con, $updateQuery);
           $a=mysqli_query($con, $deleteQuery);
           
            if (mysqli_query($con, $deleteQuery) && mysqli_query($con, $updateQuery)) {
                echo "<script>alert('Ticket canceled successfully.');</script>";
                // Refresh the page to reflect the changes
                echo "<script>window.location.href = 'bookings.php';</script>";
            } else {
                echo "<script>alert('Error canceling ticket.');</script>";
            }
        }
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
