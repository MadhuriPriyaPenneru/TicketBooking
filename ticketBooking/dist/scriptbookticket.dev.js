"use strict";

document.getElementById("bookingForm").addEventListener("submit", function (event) {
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
  xhr.open("GET", "get_trains.php?source=".concat(source, "&destination=").concat(destination, "&date=").concat(date, "&class=").concat(travelClass), true);

  xhr.onreadystatechange = function () {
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
    table.innerHTML = "\n            <tr>\n                <th>Train Number</th>\n                <th>Train Name</th>\n                <th>Departure Time</th>\n                <th>Arrival Time</th>\n                <th>Available Seats</th>\n                <th>Book Ticket</th>\n            </tr>";
    trains.forEach(function (train) {
      var row = document.createElement("tr");
      row.innerHTML = "\n                <td>".concat(train.train_number, "</td>\n                <td>").concat(train.train_name, "</td>\n                <td>").concat(train.departure_time, "</td>\n                <td>").concat(train.arrival_time, "</td>\n                <td>").concat(train.available_seats, "</td>\n                <td><button onclick=\"bookTicket('").concat(train.train_number, "', '").concat(train.departure_time, "', '").concat(train.arrival_time, "', '").concat(train.available_seats, "', '").concat(date, "')\">Book</button></td>"); // Pass date here

      table.appendChild(row);
    });
    trainList.appendChild(table);
  } else {
    trainList.innerHTML = "<p>No trains available for the selected route and date.</p>";
  }
}

function bookTicket(trainNumber, departureTime, arrivalTime, availableSeats, date) {
  var confirmation = confirm("Do you want to book a ticket for Train ".concat(trainNumber, " departing at ").concat(departureTime, " and arriving at ").concat(arrivalTime, "?"));

  if (confirmation) {
    // Redirect to payment gateway with train details and date
    window.location.href = "payment_gateway.php?train_number=".concat(trainNumber, "&departure_time=").concat(departureTime, "&arrival_time=").concat(arrivalTime, "&available_seats=").concat(availableSeats, "&date=").concat(date);
  }
}