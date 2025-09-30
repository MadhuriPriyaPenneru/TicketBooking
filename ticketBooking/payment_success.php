<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            margin-top: 50px;
        }
        .success-message {
            margin-top: 20px;
            color: green;
        }
    </style>
</head>
<body>
    <h2>Payment Successful!</h2>
    <div class="success-message">
        <p>Amount of 890 INR deducted from <?php echo isset($_GET['username']) ? $_GET['username'] : 'your account'; ?>'s account.</p>
        <p>Your ticket has been booked successfully.</p>
        <a href="generate_pdf.php">DOWNLOAD PDF</a>
    </div>
</body>
</html>
