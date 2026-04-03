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
                <li><a href="donations.php" style="border-bottom: 2px solid darkred;">Donations</a></li>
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

    <section id="breadcrumb">
  <div class="container">
    <p><a href="index.php">Home</a> / <span>Donations</span></p>
  </div>
</section>

<section id="requests">
  <!-- Title -->
  <div class="title">
    <h2>Donations</h2>
    <hr class="line">
  </div>

  <!-- Search Form -->
  <div class="container">
   
  </div>

  <!-- Donor Table -->
  <div class="container donor-container">

     <form action="" method="post" class="search-form">
      <select name="btype" required>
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

      <select name="city" required>
        <option value="">City</option>
        <option value="Akola">Akola</option>
        <option value="Amravati">Amravati</option>
        <option value="Aurangabad">Aurangabad</option>
        <option value="Nagpur">Nagpur</option>
        <option value="Mumbai">Mumbai</option>
        <option value="Nashik">Nashik</option>
        <option value="Pune">Pune</option>
        <option value="Wardha">Wardha</option>
      </select>

      <button type="submit" class="btn-search">Search</button>
    </form>
    <div class="message-box">City parameter not provided.</div>
    <table class="donor-table">
      <thead>
        <tr>
          <th>Id</th>
          <th>Name</th>
          <th>Email</th>
          <th>Date of Birth</th>
          <th>Blood Group</th>
          <th>City</th>
          <th>Phone</th>
          <th>Gender</th>
        </tr>
      </thead>
      <tbody>
        <!-- Example row -->
        <tr>
          <td>1</td>
          <td>Rahul Sharma</td>
          <td>rahul@gmail.com</td>
          <td>1995-06-12</td>
          <td>A+</td>
          <td>Mumbai</td>
          <td>9876543210</td>
          <td>Male</td>
        </tr>
      </tbody>
    </table>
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