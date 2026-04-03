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
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="donations.php">Donations</a></li>
                <li><a href="request.php">Request</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>

            <!-- Right Navigation -->
            <ul class="nav-right">
                <li><a href="register.php">New Donor</a></li>
                <li><a href="signup.php" style="border-bottom: 2px solid darkred;">Sign In</a></li>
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

    <section id="breadcrumb">
  <div class="container">
    <p><a href="index.php">Home</a> / <span>signup</span></p>
  </div>
</section>

    <section class="form-container">
        <h2>🔑 User Login</h2>
        <form action="#" method="post" class="donor-form">
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <input type="text" id="city" name="city" placeholder="Enter your city" required>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="extra-links" style="text-align:center; margin-top:15px;">
            <a href="#">Forgot Password?</a> | <a href="register.php">Create Account</a>
        </div>
    </section>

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

</body>

</html>