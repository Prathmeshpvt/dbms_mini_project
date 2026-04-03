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
                <li><a href="#about">About</a></li>
                <li><a href="#donate">Donate</a></li>
                <li><a href="#request">Request</a></li>
                <li><a href="#register">Register</a></li>
                <li><a href="#signup">Sign Up</a></li>
            </ul>

            <!-- Right Navigation -->
            <ul class="nav-right">
                <li><a href="index.php">New Register</a></li>
                <li><a href="#signin">Sign In</a></li>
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