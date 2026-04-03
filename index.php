<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="toggle.css">


</head>

<body>

    <header>
        <h1>🩸 Blood Bank</h1>

        <nav>
            <!-- Left Navigation -->
            <ul class="nav-left">
                <li><a href="index.php" style="border-bottom: 2px solid darkred;">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="donations.php">Donations</a></li>
                <li><a href="request.php">Request</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>

            <!-- Right Navigation -->
            <ul class="nav-right">
                <li><a href="register.php">New Donor</a></li>
                <li><a href="signup.php">Sign In</a></li>
                <li>
                    <label class="icon-toggle">
                        <input type="checkbox" id="toggle">
                        <span class="icon-slider"></span>
                    </label>
                </li>
            </ul>
        </nav>

        <!-- Toggle button at rightmost -->
        <span class="menu-toggle">☰</span>
    </header>

    

    <!-- Hero Section -->
    <section class="hero">
        <img src="./res/hero.jpg" alt="Donate Blood" class="hero-image">
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stat-box">
            <h2>1,250</h2>
            <p>Registered Donors</p>
        </div>
        <div class="stat-box">
            <h2>980</h2>
            <p>Recipients Helped</p>
        </div>
        <div class="stat-box">
            <h2>8</h2>
            <p>Blood Groups Available</p>
        </div>
    </section>

    <section class="stats">
        <div class="stat-box">
            <a href="donations.php"><h2>Donations</h2></a>
            <p>Search For Blood</p>
        </div>
        <div class="stat-box">
            <a href="request.php"><h2>Reciever</h2></a>
            <p>Recipients Helped</p>
        </div>
        <div class="stat-box">
            <a href="donate.php"><h2>Donor</h2></a>
            <p>Donates Blood</p>
        </div>
    </section>
    <!-- About Section -->
    <section class="about">
        <img src="./res/2nd.jpg" alt="Blood Donation">
        <div class="about-text">
            <h2>Why Donate Blood?</h2>
            <p>Every donation counts! Blood donation is safe, simple, and saves lives. Join us in helping hospitals and
                patients in need. Regular donation can help maintain your own health and gives hope to those in critical
                conditions. Your one-time effort can save multiple lives.</p>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <h2>Be a Hero Today</h2>
        <button class="btn-cta" onclick="window.location.href='register.php'">Register as Donor</button>
    </section>
    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('nav');
        menuToggle.addEventListener('click', () => {
            nav.classList.toggle('active');
        });

        //toggle button
        const toggle = document.getElementById("toggle");
        toggle.addEventListener("change", () => {
            document.body.style.backgroundColor = toggle.checked ? "#1a1a2e" : "#f4f4f4";
        });
    </script>
    <footer>
        <div class="footer-container">
            <p>🩸 Blood Bank &copy; 2025 | All Rights Reserved</p>
            <div class="footer-links">
                <a href="index.php">Home</a> |
                <a href="about.php">About</a> |
                <a href="contact.php">Contact</a>
            </div>
        </div>
    </footer>
</body>

</html>