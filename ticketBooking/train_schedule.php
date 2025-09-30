<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.16/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900 font-sans">
    <div class="container mx-auto max-w-lg py-8">
        <h2 class="text-2xl font-bold mb-4">Enter Train Number to View Schedule</h2>
        <form method="post" class="mb-8">
            <div class="flex">
                <label for="trainNumber" class="mr-2">Enter Train Number:</label>
                <input type="text" id="trainNumber" name="trainNumber" class="border border-gray-300 rounded px-4 py-2 flex-1" required>
                <button type="submit" name="submit" class="ml-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Submit</button>
            </div>
        </form>

        <div class="bg-white rounded shadow-lg">
            <?php
            // Connect to the database
            $con = mysqli_connect("localhost", "root", "", "ticketBooking");

            // Check connection
            if (mysqli_connect_errno()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                exit();
            }

            // Check if form is submitted
            if (isset($_POST['submit'])) {
                // Get the train number from the form
                $trainNumber = $_POST['trainNumber'];

                // Query to retrieve the schedule for the given train number
                $query = "SELECT schedule FROM train_schedule WHERE train_number = '$trainNumber'";
                $result = mysqli_query($con, $query);

                // Check if there are any rows returned
                if (mysqli_num_rows($result) > 0) {
                    // Fetch the schedule from the result
                    $row = mysqli_fetch_assoc($result);
                    $scheduleJSON = $row['schedule'];

                    // Decode the JSON string to an array
                    $scheduleArray = json_decode($scheduleJSON, true);

                    // Check if decoding was successful
                    if ($scheduleArray !== null) {
                        // Print the schedule
                        echo "<div class='p-4'>";
                        echo "<h2 class='text-xl font-bold mb-4'>Schedule for Train $trainNumber</h2>";
                        echo "<table class='table-auto w-full'>";
                        echo "<thead><tr><th class='px-4 py-2'>Station Name</th><th class='px-4 py-2'>Arrival Time</th><th class='px-4 py-2'>Departure Time</th><th class='px-4 py-2'>Kilometers Till Date</th></tr></thead>";
                        echo "<tbody>";

                        foreach ($scheduleArray as $station) {
                            echo "<tr>";
                            echo "<td class='border px-4 py-2'>" . $station['station_name'] . "</td>";
                            echo "<td class='border px-4 py-2'>" . $station['arrival_time'] . "</td>";
                            echo "<td class='border px-4 py-2'>" . $station['departure_time'] . "</td>";
                            echo "<td class='border px-4 py-2'>" . $station['km_till_date'] . "</td>";
                            echo "</tr>";
                        }

                        echo "</tbody>";
                        echo "</table>";
                        echo "</div>";
                    } else {
                        echo "Failed to decode schedule JSON.";
                    }
                } else {
                    echo "<div class='p-4'><p>No schedule found for Train $trainNumber.</p></div>";
                }
            }

            // Close the database connection
            mysqli_close($con);
            ?>
        </div>
    </div>
</body>
</html>
