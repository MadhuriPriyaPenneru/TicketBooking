document.getElementById("bookingForm").addEventListener("submit", function(event) {
    event.preventDefault();
    var source = document.getElementById("source").value;
    var destination = document.getElementById("destination").value;
    var date = document.getElementById("date").value;
    var travelClass = document.getElementById("class").value;
    
    searchTrains(source, destination, date, travelClass);
});

function searchTrains(source, destination, date, travelClass) {
    // AJAX request to PHP script to get train details
    var xhr = new XMLHttpRequest();
    xhr.open("GET", `get_trains.php?source=${source}&destination=${destination}&date=${date}&class=${travelClass}`, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            displayTrains(response, date); // Pass date to displayTrains function
        }
    };
    xhr.send();
}

function displayTrains(trains, date) {
    var trainList = document.getElementById("trainList");
    trainList.innerHTML = "";
    
    if (trains.length > 0) {
        var table = document.createElement("table");
        table.innerHTML = `
            <tr>
                <th>Train Number</th>
                <th>Train Name</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Available Seats</th>
                <th>Book Ticket</th>
            </tr>`;
        
        trains.forEach(function(train) {
            var row = document.createElement("tr");
            row.innerHTML = `
                <td>${train.train_number}</td>
                <td>${train.train_name}</td>
                <td>${train.departure_time}</td>
                <td>${train.arrival_time}</td>
                <td>${train.available_seats}</td>
                <td><button onclick="bookTicket('${train.train_number}', '${train.departure_time}', '${train.arrival_time}', '${train.available_seats}', '${date}')">Book</button></td>`; // Pass date here
            table.appendChild(row);
        });

        trainList.appendChild(table);
    } else {
        trainList.innerHTML = "<p>No trains available for the selected route and date.</p>";
    }
}

function bookTicket(trainNumber, departureTime, arrivalTime, availableSeats, date) {
    var confirmation = confirm(`Do you want to book a ticket for Train ${trainNumber} departing at ${departureTime} and arriving at ${arrivalTime}?`);
    if (confirmation) {
        // Redirect to payment gateway with train details and date
        window.location.href = `payment_gateway.php?train_number=${trainNumber}&departure_time=${departureTime}&arrival_time=${arrivalTime}&available_seats=${availableSeats}&date=${date}`;
    }
}
