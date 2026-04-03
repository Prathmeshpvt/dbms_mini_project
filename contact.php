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
                <li><a href="index.php" >Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="donations.php">Donations</a></li>
                <li><a href="request.php">Request</a></li>
                <li><a href="contact.php" style="border-bottom: 2px solid darkred;">Contact Us</a></li>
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

<section id="breadcrumb">
  <div class="container">
    <p><a href="index.php">Home</a> / <span>Contact Us</span></p>
  </div>
</section>

<section id="contact">
  <div class="container">
    

      <!-- Contact Details -->
      <div class="col card">
        <div class="card-header">Contact Details</div>
        <div class="card-body">
          <p><strong>Name:</strong> Coder Xv</p>
          <p><strong>Mobile:</strong> +91 2234456544</p>
          <p><strong>Email:</strong> coderxv333@gmail.com</p>
        </div>
        <div class="card-footer">
          <h3>Find Us On</h3>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-square"></i></a>
            <a href="#"><i class="fab fa-twitter-square"></i></a>
            <a href="#"><i class="fab fa-whatsapp-square"></i></a>
            <a href="#"><i class="fab fa-youtube-square"></i></a>
          </div>
        </div>
      </div>

      <!-- Feedback Form -->
      <div class="col card">
        <div class="card-header">Feedback</div>
        <div class="card-body">
          <form>
            <input type="text" placeholder="Name" required>
            <input type="email" placeholder="Email" required>
            <textarea placeholder="Message" rows="5" required></textarea>
            <button type="submit" class="btn-send">Send</button>
          </form>
    
      </div>

    </div>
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