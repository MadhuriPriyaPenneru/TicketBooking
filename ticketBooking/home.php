<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar with Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom CSS */
        .navbar-nav .nav-link {
            margin-right: 15px; /* Adjust as needed */
            transition: background-color 2s, color 2s, border-radius 2s, padding 2s; /* Add transition */
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:active {
            background-color: #007bff; /* Change background color on hover or click */
            color: #fff; /* Change text color on hover or click */
            border-radius: 50px; /* Create pill-like shape */
            padding: 8px 16px; /* Adjust padding */
        }

        .vertical-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            text-align: center;
        }

        /* Container to fit carousel */
        .carousel-container {
            max-width: 100%; /* Ensure it doesn't exceed the viewport width */
            overflow: hidden; /* Hide any overflowing content */
        }

        /* Set carousel to fit container */
        .carousel {
            width: 100%;
        }

        /* Set carousel images to fixed height */
        .carousel-item img {
            width: auto;
            height: 800px; /* Set fixed height */
            object-fit: cover; /* Maintain aspect ratio and cover container */
        }

        /* Footer */
        .footer {
            background-color: #212529;
            color: #fff;
            padding: 40px 0;
        }

        .social-links a {
            color: #fff;
            margin-right: 20px;
            transition: color 0.3s;
        }

        .social-links a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>
    <nav class="navbar bg-dark border-bottom border-body" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="https://indianrailways.gov.in/">Indian Railways</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="welcome.php">Home</a>
                    <a class="nav-link" href="account.php">Account</a>
                    <a class="nav-link" href="transactions.php">Transactions</a>
                    <a class="nav-link" href="faq.html">FAQ</a>
                    <a class="nav-link" href="logout.php">Log Out</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="carousel-container">
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="background-home1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="ba.avif" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="background-home2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="background-home3.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <footer class="footer text-center">
        <div class="social-links">
            <a href="https://www.facebook.com/IndianRailways" target="_blank">Facebook</a>
            <a href="https://www.instagram.com/indianrailways/" target="_blank">Instagram</a>
        </div>
        <div>Contact Us: contact@indianrailways.gov.in</div>
    </footer>

    <!-- Bootstrap bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
