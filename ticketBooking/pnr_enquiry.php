<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "ticketBooking");

$pnr = '';
$trainNumber = '';
$departureTime = '';
$arrivalTime = '';
$statusMessage = '';

if ($con) {
    if (isset($_POST['search'])) {
        $pnr = $_POST['pnr'];
        
        $query = "SELECT * FROM ticketinfo WHERE ticket_id = '$pnr'";
        $result = mysqli_query($con, $query);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $trainNumber = $row['train_number'];
            $departureTime = $row['departure_time'];
            $arrivalTime = $row['arrival_time'];
        } else {
            $statusMessage = "Invalid PNR";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNR Status</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Check PNR Status</h2>
        <form method="post">
            <label for="pnr">Enter PNR Number:</label>
            <input type="text" id="pnr" name="pnr" value="<?php echo $pnr; ?>" required>
            <button type="submit" name="search">Search</button>
        </form>

        <?php if ($trainNumber != ''): ?>
        <hr>
        <h3>Confirmed Details</h3>
        <p>PNR Number: <?php echo $pnr; ?></p>
        <p>Train Number: <?php echo $trainNumber; ?></p>
        <p>Departure Time: <?php echo $departureTime; ?></p>
        <p>Arrival Time: <?php echo $arrivalTime; ?></p>
        <?php else: ?>
        <p><?php echo $statusMessage; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
