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
                <li><a href="register.php" style="border-bottom: 2px solid darkred;">New Donor</a></li>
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

    <section id="breadcrumb">
        <div class="container">
            <p><a href="index.php">Home</a> / <span>Register</span></p>
        </div>
    </section>

    <section class="form-container">
        <h2>🩸 Donor Registration</h2>
        <form action="register_pr_db.php" method="post" class="donor-form">
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            <input type="tel" id="mobile" name="mobile" placeholder="Enter your mobile number" pattern="[0-9]{10}" required>
            <input type="date" id="dob" name="dob" required>
            <select name="btype" id="type" required="">
                <option value="">Blood Type</option>
                <option value="A+">A+</option>
                <option value="B+">B+</option>
                <option value="O+">O+</option>
                <option value="AB+">AB+</option>
                <option value="A-">A-</option>
                <option value="B-">B-</option>
                <option value="O-">O-</option>
                <option value="AB-">AB-</option>
            </select>
            <select name="city" id="Gov" required="">
                <option value="">City</option>
                <option value="Akola">Akola</option>
                <option value="Amravati">Amravati</option>
                <option value="Aurangabad">Aurangabad</option>
                <option value="Gondia">Gondia</option>
                <option value="Mumbai City">Mumbai City</option>
                <option value="Nagpur">Nagpur</option>
                <option value="Nanded">Nanded</option>
                <option value="Nashik">Nashik</option>
                <option value="Pune">Pune</option>
                <option value="Wardha">Wardha</option>
                <option value="Washim">Washim</option>
                <option value="Yavatmal">Yavatmal</option>
            </select>
            <select name="gender" id="gender" required>
                <option value="">Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <button type="submit" class="btn-submit">Register</button>
        </form>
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